<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "penjual".
 *
 * @property int $id
 * @property int $id_user
 * @property string $username
 * @property string $password
 * @property string $nama_toko
 * @property string $alamat
 * @property float $saldo
 *
 * @property Produk[] $produks
 * @property User $user
 */
class Penjual extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'penjual';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_user', 'username', 'password', 'nama_toko', 'alamat', 'saldo'], 'required'],
            [['id_user'], 'integer'],
            [['alamat'], 'string'],
            [['saldo'], 'number'],
            [['username', 'nama_toko'], 'string', 'max' => 200],
            [['password'], 'string', 'max' => 100],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_user' => 'Id User',
            'username' => 'Username',
            'password' => 'Password',
            'nama_toko' => 'Nama Toko',
            'alamat' => 'Alamat',
            'saldo' => 'Saldo',
        ];
    }

    /**
     * Gets query for [[Produks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduks()
    {
        return $this->hasMany(Produk::class, ['penjual_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id_user' => 'id_user']);
    }

}
