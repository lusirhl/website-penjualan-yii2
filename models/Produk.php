<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * This is the model class for table "produk".
 *
 * @property int $id
 * @property string|null $nama_produk
 * @property int|null $harga
 * @property int|null $stok
 * @property string|null $deskripsi
 * @property string|null $foto
 */
class Produk extends ActiveRecord
{
    /** @var UploadedFile */
    public $imageFile;

    public static function tableName()
    {
        return 'produk';
    }

    public function rules()
    {
        return [
            [['nama_produk', 'harga', 'stok'], 'required'],
            [['harga', 'stok'], 'integer'],
            [['deskripsi'], 'string'],
            [['nama_produk'], 'string', 'max' => 100],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama_produk' => 'Nama Produk',
            'harga' => 'Harga',
            'stok' => 'Stok',
            'deskripsi' => 'Deskripsi',
            'imageFile' => 'Foto Produk',
        ];
    }

    public function upload()
    {
        if ($this->validate() && $this->imageFile) {
            $fileName = time() . '_' . $this->imageFile->baseName . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs(Yii::getAlias('@webroot/uploads/') . $fileName);
            $this->foto = $fileName;
            return true;
        }
        return false;
    }
}
