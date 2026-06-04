<?php
namespace app\models;

use yii\base\Model;

class RegisterForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $password_repeat;
    public $role;

    public function rules()
    {
        return [
            [['username', 'email', 'password', 'password_repeat', 'role'], 'required'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
            ['username', 'unique', 'targetClass' => User::class],
            ['email', 'unique', 'targetClass' => User::class],
            ['role', 'in', 'range' => ['jobseeker', 'employer']],
        ];
    }

    public function register()
    {
        if (!$this->validate()) return false;

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->role = $this->role;
        $user->status = 10;
        $user->setPassword($this->password);
        $user->created_at = time();
        $user->updated_at = time();

        return $user->save();
    }
}