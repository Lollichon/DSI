<?php namespace App\Models;
use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id','package_id','game_id','player_id','status','created_at'];
    protected $useTimestamps = false;
}
