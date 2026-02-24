<?php

namespace App\Models\Auth;

use App\Models\Eselon;
use App\Models\jabatan;
use App\Models\Golongan;
use App\Models\SPPD;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;
    use Notifiable;

    protected $fillable = [
        'nama', 'nip', 'alamat', 'password', 'tanggal_lahir',
        'golongan', 'jabatan', 'created_at', 'updated_at', 'role'
    ];

    public function jabatan()
    {
        return $this->hasOne(Jabatan::class);
    }

    public function golongan()
    {
        return $this->hasOne(Golongan::class);
    }

    public function eselon()
    {
        return $this->hasOne(Eselon::class);
    }

    public function sppd()
    {
        return $this->belongsToMany(Sppd::class, 'sppd_users', 'users_id', 'sppd_id');
    }

    /**
     * Memperbaiki error TypeError pada PHP 8.x
     * Menghapus DB::raw() agar argument berupa string murni.
     */
    public static function enum_get($table, $column)
    {
        // Perbaikan: Hapus DB::raw() dan gunakan parameter binding untuk keamanan
        $results = DB::select("SHOW COLUMNS FROM $table WHERE Field = ?", [$column]);

        if (empty($results)) {
            return collect([]);
        }

        $type = $results[0]->Type;
        preg_match('/^enum\((.*)\)$/', $type, $matches);

        $enum = [];
        $no = 1;

        if (isset($matches[1])) {
            foreach (explode(',', $matches[1]) as $value) {
                $v = trim($value, "'");
                $enum[$no] = $v;
                $no++;
            }
        }

        return collect($enum);
    }

    public static function role_check($role)
    {
        $roles = collect($role);
        foreach ($roles as $r) {
            // Pastikan user sedang login sebelum cek role
            if (Auth::check() && $r == Auth::user()->role) {
                return true;
            }
        }
        return false;
    }

    // Fungsi Diluar
    public static function getUser()
    {
        return User::where('id', Auth::user()->id)->first();
    }

    public static function destroy($user)
    {
        $user->delete();
    }
}
