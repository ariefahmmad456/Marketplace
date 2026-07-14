<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id_user
 * @property string $username
 * @property string $password
 * @property string $role
 * @property string $foto
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Admin[] $admins
 * @property Pembeli[] $pembelis
 * @property Penjual[] $penjuals
 */
class User extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ROLE_ADMIN = 'Admin';
    const ROLE_SELLER = 'Penjual';
    const ROLE_CUSTOMER = 'Pembeli';
    const STATUS_AKTIF = 'Aktif';
    const STATUS_NON_AKTIF = 'Non Aktif';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'password', 'role', 'foto', 'status', 'created_at', 'updated_at'], 'required'],
            [['role', 'status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['username'], 'string', 'max' => 200],
            [['password'], 'string', 'max' => 100],
            [['foto'], 'string', 'max' => 255],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_user' => 'Id User',
            'username' => 'Username',
            'password' => 'Password',
            'role' => 'Role',
            'foto' => 'Foto',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Admins]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAdmins()
    {
        return $this->hasMany(Admin::class, ['id_user' => 'id_user']);
    }

    /**
     * Gets query for [[Pembelis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPembelis()
    {
        return $this->hasMany(Pembeli::class, ['id_user' => 'id_user']);
    }

    /**
     * Gets query for [[Penjuals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPenjuals()
    {
        return $this->hasMany(Penjual::class, ['id_user' => 'id_user']);
    }


    /**
     * column role ENUM value labels
     * @return string[]
     */
    public static function optsRole()
    {
        return [
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_SELLER => 'Penjual',
            self::ROLE_CUSTOMER => 'Pembeli',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_NON_AKTIF => 'Non Aktif',
        ];
    }

    /**
     * @return string
     */
    public function displayRole()
    {
        return self::optsRole()[$this->role];
    }

    /**
     * @return bool
     */
    public function isRoleAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function setRoleToAdmin()
    {
        $this->role = self::ROLE_ADMIN;
    }

    /**
     * @return bool
     */
    public function isRoleSeller()
    {
        return $this->role === self::ROLE_SELLER;
    }

    public function setRoleToSeller()
    {
        $this->role = self::ROLE_SELLER;
    }

    /**
     * @return bool
     */
    public function isRoleCustomer()
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function setRoleToCustomer()
    {
        $this->role = self::ROLE_CUSTOMER;
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusAktif()
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function setStatusToAktif()
    {
        $this->status = self::STATUS_AKTIF;
    }

    /**
     * @return bool
     */
    public function isStatusNonAktif()
    {
        return $this->status === self::STATUS_NON_AKTIF;
    }

    public function setStatusToNonAktif()
    {
        $this->status = self::STATUS_NON_AKTIF;
    }
}
