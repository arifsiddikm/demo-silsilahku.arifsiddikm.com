<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Silsilah;
use App\Models\FamilyMember;
use App\Models\FamilyRelation;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin & demo users ────────────────────────────────────────────
        $admin = User::create(['name'=>'Admin SilsilahKu','email'=>'admin@silsilahku.com','password'=>Hash::make('admin123'),'role'=>'admin','is_active'=>true]);
        $demo  = User::create(['name'=>'Budi Santoso','email'=>'demo@silsilahku.com','password'=>Hash::make('demo123'),'role'=>'user','is_active'=>true]);

        // ── Dummy user 2 ──────────────────────────────────────────────────
        $user2 = User::create(['name'=>'Siti Rahayu','email'=>'siti@silsilahku.com','password'=>Hash::make('user123'),'role'=>'user','is_active'=>true]);

        // ════════════════════════════════════════════════════════════════════
        // Silsilah 1 – Keluarga Besar Santoso (milik demo)
        // ════════════════════════════════════════════════════════════════════
        $s1 = Silsilah::create(['user_id'=>$demo->id,'name'=>'Keluarga Besar Santoso','description'=>'Silsilah keluarga Santoso dari generasi ke generasi.']);

        $kakek = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'H. Santoso','gender'=>'male','birth_date'=>'1945-03-15','birth_place'=>'Solo','occupation'=>'Pensiunan PNS','pos_x'=>320,'pos_y'=>60]);
        $nenek = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Hj. Mujiati','gender'=>'female','birth_date'=>'1948-07-22','birth_place'=>'Solo','occupation'=>'Ibu Rumah Tangga','pos_x'=>510,'pos_y'=>60]);
        $ayah  = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Budi Santoso','gender'=>'male','birth_date'=>'1972-05-10','birth_place'=>'Solo','occupation'=>'Pengusaha','pos_x'=>130,'pos_y'=>240,'phone'=>'081234567890','email'=>'budi@email.com']);
        $ibu   = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Sri Wahyuni','gender'=>'female','birth_date'=>'1975-11-03','birth_place'=>'Yogyakarta','occupation'=>'Guru SD','pos_x'=>320,'pos_y'=>240]);
        $paman = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Eko Santoso','gender'=>'male','birth_date'=>'1978-02-28','birth_place'=>'Solo','occupation'=>'Dokter','pos_x'=>510,'pos_y'=>240]);
        $bibi  = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Rina Lestari','gender'=>'female','birth_date'=>'1980-09-14','birth_place'=>'Semarang','occupation'=>'Apoteker','pos_x'=>700,'pos_y'=>240]);
        $anak1 = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Fajar Santoso','gender'=>'male','birth_date'=>'2000-08-17','birth_place'=>'Jakarta','occupation'=>'Mahasiswa','pos_x'=>80,'pos_y'=>430]);
        $anak2 = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Dewi Santoso','gender'=>'female','birth_date'=>'2003-12-25','birth_place'=>'Jakarta','occupation'=>'Pelajar SMA','pos_x'=>270,'pos_y'=>430]);
        $anak3 = FamilyMember::create(['silsilah_id'=>$s1->id,'user_id'=>$demo->id,'name'=>'Reza Santoso','gender'=>'male','birth_date'=>'1999-06-10','birth_place'=>'Jakarta','occupation'=>'Software Engineer','pos_x'=>460,'pos_y'=>430]);

        // Relations silsilah 1
        $rels1 = [
            [$kakek->id,$nenek->id,'spouse'],[$kakek->id,$ayah->id,'parent'],[$kakek->id,$paman->id,'parent'],
            [$nenek->id,$ayah->id,'parent'],[$nenek->id,$paman->id,'parent'],
            [$ayah->id,$ibu->id,'spouse'],[$paman->id,$bibi->id,'spouse'],
            [$ayah->id,$anak1->id,'parent'],[$ayah->id,$anak2->id,'parent'],
            [$ibu->id,$anak1->id,'parent'],[$ibu->id,$anak2->id,'parent'],
            [$paman->id,$anak3->id,'parent'],[$bibi->id,$anak3->id,'parent'],
            [$ayah->id,$paman->id,'sibling'],
        ];
        foreach($rels1 as $r) FamilyRelation::create(['silsilah_id'=>$s1->id,'member_from_id'=>$r[0],'member_to_id'=>$r[1],'relation_type'=>$r[2]]);
        $s1->update(['member_count'=>FamilyMember::where('silsilah_id',$s1->id)->count()]);

        // ════════════════════════════════════════════════════════════════════
        // Silsilah 2 – Keluarga Ibu Sri (milik demo, silsilah kedua)
        // ════════════════════════════════════════════════════════════════════
        $s2 = Silsilah::create(['user_id'=>$demo->id,'name'=>'Keluarga Wahyuni','description'=>'Silsilah dari pihak ibu.']);

        $gkk = FamilyMember::create(['silsilah_id'=>$s2->id,'user_id'=>$demo->id,'name'=>'H. Wahyono','gender'=>'male','birth_date'=>'1940-01-05','birth_place'=>'Yogyakarta','occupation'=>'Pedagang','pos_x'=>320,'pos_y'=>60]);
        $gnk = FamilyMember::create(['silsilah_id'=>$s2->id,'user_id'=>$demo->id,'name'=>'Hj. Sumiati','gender'=>'female','birth_date'=>'1943-04-18','birth_place'=>'Yogyakarta','occupation'=>'Ibu Rumah Tangga','pos_x'=>510,'pos_y'=>60]);
        $ibu2= FamilyMember::create(['silsilah_id'=>$s2->id,'user_id'=>$demo->id,'name'=>'Sri Wahyuni','gender'=>'female','birth_date'=>'1975-11-03','birth_place'=>'Yogyakarta','occupation'=>'Guru SD','pos_x'=>220,'pos_y'=>240]);
        $bk2 = FamilyMember::create(['silsilah_id'=>$s2->id,'user_id'=>$demo->id,'name'=>'Agus Wahyono','gender'=>'male','birth_date'=>'1977-08-22','birth_place'=>'Yogyakarta','occupation'=>'Polisi','pos_x'=>500,'pos_y'=>240]);

        $rels2 = [[$gkk->id,$gnk->id,'spouse'],[$gkk->id,$ibu2->id,'parent'],[$gkk->id,$bk2->id,'parent'],[$gnk->id,$ibu2->id,'parent'],[$gnk->id,$bk2->id,'parent'],[$ibu2->id,$bk2->id,'sibling']];
        foreach($rels2 as $r) FamilyRelation::create(['silsilah_id'=>$s2->id,'member_from_id'=>$r[0],'member_to_id'=>$r[1],'relation_type'=>$r[2]]);
        $s2->update(['member_count'=>FamilyMember::where('silsilah_id',$s2->id)->count()]);

        // ════════════════════════════════════════════════════════════════════
        // Silsilah 3 – Keluarga Rahayu (milik user2)
        // ════════════════════════════════════════════════════════════════════
        $s3 = Silsilah::create(['user_id'=>$user2->id,'name'=>'Keluarga Rahayu','description'=>'Dokumentasi silsilah keluarga kami.']);

        $p1 = FamilyMember::create(['silsilah_id'=>$s3->id,'user_id'=>$user2->id,'name'=>'Ahmad Rahayu','gender'=>'male','birth_date'=>'1965-09-20','birth_place'=>'Bandung','occupation'=>'Insinyur','pos_x'=>300,'pos_y'=>60]);
        $p2 = FamilyMember::create(['silsilah_id'=>$s3->id,'user_id'=>$user2->id,'name'=>'Nurul Huda','gender'=>'female','birth_date'=>'1968-12-11','birth_place'=>'Bandung','occupation'=>'Bidan','pos_x'=>490,'pos_y'=>60]);
        $c1 = FamilyMember::create(['silsilah_id'=>$s3->id,'user_id'=>$user2->id,'name'=>'Siti Rahayu','gender'=>'female','birth_date'=>'1992-06-14','birth_place'=>'Bandung','occupation'=>'Desainer','pos_x'=>170,'pos_y'=>250]);
        $c2 = FamilyMember::create(['silsilah_id'=>$s3->id,'user_id'=>$user2->id,'name'=>'Rizky Rahayu','gender'=>'male','birth_date'=>'1995-03-28','birth_place'=>'Bandung','occupation'=>'Arsitek','pos_x'=>390,'pos_y'=>250]);
        $c3 = FamilyMember::create(['silsilah_id'=>$s3->id,'user_id'=>$user2->id,'name'=>'Nisa Rahayu','gender'=>'female','birth_date'=>'1998-11-05','birth_place'=>'Bandung','occupation'=>'Mahasiswi','pos_x'=>610,'pos_y'=>250]);

        $rels3 = [[$p1->id,$p2->id,'spouse'],[$p1->id,$c1->id,'parent'],[$p1->id,$c2->id,'parent'],[$p1->id,$c3->id,'parent'],[$p2->id,$c1->id,'parent'],[$p2->id,$c2->id,'parent'],[$p2->id,$c3->id,'parent'],[$c1->id,$c2->id,'sibling'],[$c2->id,$c3->id,'sibling']];
        foreach($rels3 as $r) FamilyRelation::create(['silsilah_id'=>$s3->id,'member_from_id'=>$r[0],'member_to_id'=>$r[1],'relation_type'=>$r[2]]);
        $s3->update(['member_count'=>FamilyMember::where('silsilah_id',$s3->id)->count()]);

        // ── Testimonials ──────────────────────────────────────────────────
        $testimonials = [
            ['name'=>'Budi Santoso',  'message'=>'Aplikasi luar biasa! Saya bisa mendokumentasikan silsilah keluarga besar kami dengan mudah dan rapi.','rating'=>5],
            ['name'=>'Siti Rahayu',   'message'=>'Sangat membantu untuk merekam sejarah keluarga. Fitur drag-drop pohon keluarganya keren sekali!','rating'=>5],
            ['name'=>'Ahmad Fauzi',   'message'=>'Desainnya cantik, mudah digunakan. Bisa cetak PDF pula, sangat berguna saat reuni keluarga.','rating'=>5],
            ['name'=>'Dewi Kusuma',   'message'=>'Bisa upload foto setiap anggota. Jadi kenangan indah untuk generasi mendatang.','rating'=>4],
            ['name'=>'Reza Pratama',  'message'=>'Platform terbaik untuk mendokumentasikan silsilah. Antarmukanya modern dan responsif.','rating'=>5],
            ['name'=>'Nur Hidayati',  'message'=>'Fitur multi silsilah sangat berguna. Bisa buat beberapa kelompok keluarga sekaligus.','rating'=>5],
            ['name'=>'Hendra Wijaya', 'message'=>'Sangat mudah menghubungkan relasi anggota keluarga. Diagram pohonnya jelas dan interaktif!','rating'=>5],
        ];
        foreach($testimonials as $t) Testimonial::create($t+['is_active'=>true]);
    }
}
