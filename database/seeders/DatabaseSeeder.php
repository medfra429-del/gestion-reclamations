<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\User;
class DatabaseSeeder extends Seeder {public function run():void{User::firstOrCreate(['email'=>'admin@demo.com'],['name'=>'Administrateur','password'=>'Admin123!','role'=>'admin','phone'=>'0600000000','address'=>'Taourirt']);}}
