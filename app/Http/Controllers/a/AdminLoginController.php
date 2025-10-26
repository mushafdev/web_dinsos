<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AdminLoginController extends Controller
{
    const MAX_LOGIN_ATTEMPTS = 3;
    const LOCKOUT_TIME = 3; // menit

    public function index()
    {
        return view('a.pages.login');
    }

    public function reload_captcha()
    {
        return response()->json(['captcha'=> captcha_src()]);
    }

    public function authenticate(Request $request)
    {
        // Cek apakah user sedang dalam lockout
        if ($this->isLockedOut($request)) {
            $seconds = $this->getLockoutTimeRemaining($request);
            return back()->withErrors([
                'username' => "Terlalu banyak percobaan login. Silakan coba lagi dalam " . ceil($seconds / 60) . " menit.",
            ])->onlyInput('username');
        }

        $rules = [
            'username'=>'required|min:5|max:50',
            'password'=>'required|min:12|max:50',
            'captcha' => 'required|captcha'
        ];

        $messages = [
            'username.required' => 'Username kosong',
            'username.min' => 'Username tidak boleh lebih kecil dari 5 karakter',
            'password.min' => 'Password tidak boleh lebih kecil dari 12 karakter',
            'password.required' => 'Password kosong',
            'captcha.required' => 'Captcha kosong',
            'captcha.captcha' => 'Please check captcha',
        ];

        $request->validate($rules, $messages);

        // PINDAHKAN: Increment login attempts HANYA jika login GAGAL (dipindah ke bawah)

        if (Auth::attempt(['username' => addslashes($request->username), 'password' => $request->password, 'aktif' => 'Y'], false)) {
            $user = Auth::user();
            
            // Cek apakah password sudah expired (6 bulan)
            if ($this->isPasswordExpired($user)) {
                Auth::logout();
                return view('errors.expired')
                    ->with('username', $request->username)
                    ->with('message', 'Kata sandi Anda telah kedaluwarsa. Silakan buat kata sandi baru.');
            }

            // Clear login attempts jika berhasil
            $this->clearLoginAttempts($request);

            $detailData = DB::table($user->type)->where('user_id', $user->id)->first();
            $request->session()->put('id', $user->id);
            $request->session()->put('detailUser', $detailData);
            $request->session()->put('role', $user->role);
            
            return redirect()->intended('/dashboard');
        }

        // BARU: Increment login attempts HANYA jika login GAGAL
        $this->incrementLoginAttempts($request);

        // Jika gagal login, cek apakah sudah mencapai limit
        if ($this->tooManyAttempts($request)) {
            $this->lockoutUser($request);
            $seconds = self::LOCKOUT_TIME * 60; // dalam detik
            
            return back()->withErrors([
                'username' => "Terlalu banyak percobaan login gagal. Akun terkunci selama " . self::LOCKOUT_TIME . " menit.",
            ])->onlyInput('username');
        }

        $attemptsLeft = self::MAX_LOGIN_ATTEMPTS - $this->getLoginAttempts($request);
        
        return back()->withErrors([
            'password' => "Username dan Password tidak valid. Sisa percobaan: {$attemptsLeft}",
        ])->onlyInput('password');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();
        return redirect('web-mng');
    }

    // Fungsi untuk halaman reset password
    public function showPasswordExpiredForm()
    {
        return view('a.pages.password-expired');
    }

    // Fungsi untuk update password yang expired
    public function updateExpiredPassword(Request $request)
    {
        $rules = [
            'username' => 'required',
            'old_password' => 'required',
            'new_password' => [
                'required',
                'min:12',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
                function ($attribute, $value, $fail) {
                    if ($this->hasRepeatingCharacters($value)) {
                        $fail('Password tidak boleh memiliki karakter yang berulang.');
                    }
                },
            ],
        ];

        $messages = [
            'new_password.min' => 'Password minimal 12 karakter',
            'new_password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ];

        $request->validate($rules, $messages);

        $user = DB::table('users')->where('username', $request->username)->first();

        if (!$user || !Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama tidak valid']);
        }

        // Cek apakah password pernah digunakan sebelumnya
        if ($this->isPasswordReused($user->id, $request->new_password)) {
            return back()->withErrors(['new_password' => 'Password ini pernah digunakan sebelumnya. Gunakan password yang berbeda.']);
        }

        // Update password
        DB::table('users')->where('id', $user->id)->update([
            'password' => Hash::make($request->new_password),
            'password_changed_at' => Carbon::now(),
        ]);

        // Simpan history password
        $this->savePasswordHistory($user->id, Hash::make($request->new_password));

        return redirect('web-mng')->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru.');
    }

    public function forgot_password()
    {
        return view('a.pages.forgot_password');
    }
    
    
    public function forgot_password_email(Request $request)
    {
        $request->validate(['email' => 'required|email']);
 
        $status = Password::sendResetLink(
            $request->only('email')
        );
     
        return $status === Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }


    public function reset_password(string $token)
    {
        return view('a.pages.reset_password', ['token' => $token]);
    }
    
    public function reset_password_update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'username' => 'nullable|min:5|unique:users,username,' . User::where('email', $request->email)->value('id'),
            'email' => 'required|email',
            'password' => 'required|min:12|confirmed',
        ]);
    
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) use ($request) {
                // Siapkan data yang akan diupdate
                $updateData = [
                    'password' => Hash::make($password),
                    'password_changed_at' => Carbon::now(),
                ];
                
                // Tambahkan username hanya jika diisi
                if ($request->filled('username')) {
                    $updateData['username'] = $request->username;
                }
                
                $user->forceFill($updateData)
                    ->setRememberToken(Str::random(60));
                
                $user->save();
    
                event(new PasswordReset($user));
            }
        );
    
        return $status === Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('success', __($status))
                    : back()->withErrors(['email' => [__($status)]]);
    }

    // Helper functions
    private function getLoginAttemptKey(Request $request)
    {
        return 'login_attempts_' . $request->ip() . '_' . $request->input('username');
    }

    private function incrementLoginAttempts(Request $request)
    {
        $key = $this->getLoginAttemptKey($request);
        $attempts = cache()->get($key, 0);
        cache()->put($key, $attempts + 1, now()->addMinutes(self::LOCKOUT_TIME));
    }

    private function getLoginAttempts(Request $request)
    {
        return cache()->get($this->getLoginAttemptKey($request), 0);
    }

    private function clearLoginAttempts(Request $request)
    {
        cache()->forget($this->getLoginAttemptKey($request));
        cache()->forget($this->getLoginAttemptKey($request) . '_lockout');
    }

    private function tooManyAttempts(Request $request)
    {
        return $this->getLoginAttempts($request) >= self::MAX_LOGIN_ATTEMPTS;
    }

    private function lockoutUser(Request $request)
    {
        $key = $this->getLoginAttemptKey($request) . '_lockout';
        cache()->put($key, true, now()->addMinutes(self::LOCKOUT_TIME));
    }

    private function isLockedOut(Request $request)
    {
        $key = $this->getLoginAttemptKey($request) . '_lockout';
        return cache()->has($key);
    }

    private function getLockoutTimeRemaining(Request $request)
    {
        $key = $this->getLoginAttemptKey($request);
        
        // Cek kapan cache akan expired
        if (cache()->has($key)) {
            // Hitung sisa waktu berdasarkan TTL cache
            return self::LOCKOUT_TIME * 60; // return dalam detik
        }
        
        return 0;
    }

    private function isPasswordExpired($user)
    {
        if (!isset($user->password_changed_at)) {
            return true; // Jika belum pernah diubah, anggap expired
        }

        $passwordAge = Carbon::parse($user->password_changed_at)->diffInMonths(Carbon::now());
        return $passwordAge >= 6;
    }

    private function hasRepeatingCharacters($password)
    {
        for ($i = 0; $i < strlen($password) - 1; $i++) {
            if ($password[$i] === $password[$i + 1]) {
                return true;
            }
        }
        return false;
    }

    private function isPasswordReused($userId, $newPassword)
    {
        $passwordHistories = DB::table('password_histories')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5) // Cek 5 password terakhir
            ->get();

        foreach ($passwordHistories as $history) {
            if (Hash::check($newPassword, $history->password)) {
                return true;
            }
        }

        return false;
    }

    private function savePasswordHistory($userId, $hashedPassword)
    {
        DB::table('password_histories')->insert([
            'user_id' => $userId,
            'password' => $hashedPassword,
            'created_at' => Carbon::now(),
        ]);
    }
}