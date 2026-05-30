<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;
use yii\web\UploadedFile;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string|null $auth_key
 * @property string|null $role
 * @property int|null $status
 * @property string $created_at
 * @property string $updated_at
 * @property resource|null $foto
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * Guardar temporalmente la contraseña anterior en caso de actualización limpia
     */
    private $_oldPassword;

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['username', 'email'], 'required'],
            [['password_hash'], 'required', 'on' => 'create'],
            [['status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['username', 'role'], 'string', 'max' => 100],
            [['email', 'password_hash'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['email'], 'unique'],
            
            // MODIFICACIÓN: Asegurar que imageFile sea validado en 'default' y 'create'
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 2, 'on' => ['default', 'create']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Nombre de Usuario',
            'email' => 'Email',
            'password_hash' => 'Contraseña',
            'role' => 'Rol',
            'status' => 'Estado',
            'imageFile' => 'Foto de Perfil',
        ];
    }

    public function afterFind()
    {
        parent::afterFind();
        // Almacenamos el hash actual por si el usuario no introduce una nueva contraseña al actualizar
        $this->_oldPassword = $this->password_hash;
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->auth_key = Yii::$app->getSecurity()->generateRandomString();
                $this->created_at = date('Y-m-d H:i:s');
            }
            
            $this->updated_at = date('Y-m-d H:i:s');

            // Procesar cambio o creación de contraseña de forma segura
            if (!empty($this->password_hash)) {
                $this->password_hash = Yii::$app->getSecurity()->generatePasswordHash($this->password_hash);
            } else {
                // Si está vacío y es una actualización, reasignamos la contraseña original intacta
                $this->password_hash = $this->_oldPassword;
            }

            // Procesar la foto subida y convertirla a binario de manera segura antes de guardar
            if ($this->imageFile instanceof UploadedFile) {
                $this->foto = file_get_contents($this->imageFile->tempName);
            }

            return true;
        }
        return false;
    }

    // Métodos de IdentityInterface
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => 10]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; 
    }

    public static function findByUsername($username)
    {
        return static::find()
            ->where(['username' => $username, 'status' => 10])
            ->orWhere(['email' => $username, 'status' => 10])
            ->one();
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->getSecurity()->validatePassword($password, $this->password_hash);
    }
}