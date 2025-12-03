<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // roles
        $this->db->table('roles')->insertBatch([
            ['name'=>'admin'],
            ['name'=>'user'],
        ]);

        // admin user (password: Admin123!)
        $pwd = password_hash('Admin123!', PASSWORD_DEFAULT);
        $this->db->table('users')->insert([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => $pwd,
            'role_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // games
        $games = [
            ['slug'=>'mobile-legends','name'=>'Mobile Legends'],
            ['slug'=>'free-fire','name'=>'Free Fire'],
            ['slug'=>'roblox','name'=>'Roblox'],
            ['slug'=>'genshin-impact','name'=>'Genshin Impact'],
            ['slug'=>'valorant','name'=>'Valorant'],
            ['slug'=>'honkai-star-rail','name'=>'Honkai Star Rail'],
            ['slug'=>'honkai-impact','name'=>'Honkai Impact'],
            ['slug'=>'pubg-mobile','name'=>'PUBG Mobile'],
            ['slug'=>'cod-mobile','name'=>'Call of Duty Mobile'],
        ];
        $this->db->table('games')->insertBatch($games);

        // packages (sample)
        $this->db->table('packages')->insertBatch([
            ['game_id'=>1,'title'=>'Diamond 50','amount'=>'50 Diamonds','price'=>25000],
            ['game_id'=>1,'title'=>'Diamond 100','amount'=>'100 Diamonds','price'=>45000],
            ['game_id'=>2,'title'=>'UC 100','amount'=>'100 UC','price'=>15000],
            ['game_id'=>3,'title'=>'Robux 400','amount'=>'400 Robux','price'=>49900],
            ['game_id'=>4,'title'=>'Genesis x50','amount'=>'50 Genesis','price'=>75000],
            ['game_id'=>5,'title'=>'VP 100','amount'=>'100 VP','price'=>40000],
        ]);
    }
}
