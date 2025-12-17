<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Permission, Role, User};

class ACLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            0 => ["Dummy 1", "d@g.com", "(GB34@a7Qhfgb,mb9%S9MRu", 0],
            1 => ["0", "new@g.com", "(fB@j7Ghfhb.cbsdsd/mdsRu", 0],
            2 => ["0", "trending@g.com", "(sdgsfB/aasaf7Qh45i./dfgfdRu", 0],
            3 => ["Super Admin", "sa@g.com", "%c[6,fU%dS[s]y2r>", 1],
            4 => ["Admin", "a@g.com", "123456789A", 1],
            // 4 => ["Admin", "a@g.com", "%c[6,fU%dS[s]y2r>", 1],
            5 => ["App User", "app_user@gmail.com", "}8/2!nk&rKg,8l).C8", 1],
            6 => ["Hossain", "hossain.twinbit@gmail.com", "vXPt8be}H#r%F7&[:", 1],
            7 => ["Mehrab", "mehrab.twinbit@gmail.com", "ZW8Jn8iZB\mz~v!Ct", 1],
            8 => ["Sadat", "sadat.twinbit@gmail.com", "@bv!7YajsbjjmDCuD\t", 1],
            9 => ["Asiful", "asiful.twinbit@gmail.com", "nNMX/6769Y%(pzq*", 1],
            10 => ["Naim", "naim.twinbit@gmail.com", "4AgWV79((]qafh456f", 1],
            11 => ["Sahil", "sahil.twinbit@gmail.com", "0z!2>B,05j{,fh4j8", 1],
            12 => ["CTO", "cto@twinbit.net", "bgfv!8shbb8l/BrD\t", 0],
        ];

        foreach ($users as $u) {
            $a = new User;
            $a->name = $u[0];
            $a->email = $u[1];
            $a->password = bcrypt($u[2]);
            $a->is_active = $u[3];
            $a->save();
        }


        $rs = [
            0 => ["name", "display_name", "description"],
            1 => ["super_admin", "Super Admin", "Super Admin"],
            2 => ["admin", "Admin", "Admin"],
            3 => ["uploader", "Uploader", "Upload ringtone and related things"],
            4 => ["dev", "Developer", "Developer"],
            5 => ["j_dev", "Junior Developer", "Junior Developer"],
            6 => ["i_dev", "Intern Developer", "Intern Developer"],
        ];

        foreach ($rs as $r) {
            $a = new Role;
            $a->name = $r[0];
            $a->display_name = $r[1];
            $a->description = $r[2];
            $a->save();
        }
        $sau = User::find(4);
        $au = User::find(5);
        $sar = Role::find(2);
        $ar = Role::find(3);
        $sau->addRole($sar);
        $au->addRole($ar);


        $ps = [
            0 => ["permission", "Permission", "Permission menu that goes under ACL"],
            1 => ["role", "Role", "Role menu that goes under ACL"],
            2 => ["user", "User", "User menu that goes under ACL"],
            3 => ["invoice", "Invoice", "Invoice Menu"],
        ];

        $superAdmin = Role::find(2);
        $admin = Role::find(3);
        $uploader = Role::find(4);
        foreach ($ps as $p) {
            $a = new Permission;
            $a->name = $p[0];
            $a->display_name = $p[1];
            $a->description = $p[2];
            $a->save();
            $superAdmin->givePermission($a);
            $admin->givePermission($a);
            if ($a->id > 3) {
                $uploader->givePermission($a);
            }
        }
    }
}
