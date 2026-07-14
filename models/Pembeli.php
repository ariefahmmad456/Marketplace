<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pembeli".
 *
 * @property int $id
 * @property int $id_user
 * @property string $username
 * @property string $password
 * @property string $nama
 * @property string $alamat
 * @property string $email
 * @property string $nomor_hp
 *
 * @property ReviewProduk[] $reviewProduks
 * @property Transaksi[] $transaksis
 * @property User $user
 */
class Pembeli extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pembeli';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_user', 'username', 'password', 'nama', 'alamat', 'email', 'nomor_hp'], 'required'],
            [['id_user'], 'integer'],
            [['alamat'], 'string'],
            [['username', 'nama'], 'string', 'max' => 100],
            [['password'], 'string', 'max' => 200],
            [['email'], 'string', 'max' => 50],
            [['nomor_hp'], 'string', 'max' => 20],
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
            'nama' => 'Nama',
            'alamat' => 'Alamat',
            'email' => 'Email',
            'nomor_hp' => 'Nomor Hp',
        ];
    }

    /**
     * Gets query for [[ReviewProduks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReviewProduks()
    {
        return $this->hasMany(ReviewProduk::class, ['pembeli_id' => 'id']);
    }

    /**
     * Gets query for [[Transaksis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaksis()
    {
        return $this->hasMany(Transaksi::class, ['pembeli_id' => 'id']);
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
