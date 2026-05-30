<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\db\Query;

class RegisterForm extends Model
{
    public $username;
    public $password;
    public $password_repeat;
    public $agreeTerms;

    public function rules()
    {
        return [
            [['username', 'password', 'password_repeat'], 'required', 'message' => '{attribute} no puede estar vacío.'],
            ['username', 'string', 'min' => 4, 'max' => 255],
            ['password', 'string', 'min' => 6, 'message' => 'La contraseña debe tener al menos 6 caracteres.'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Las contraseñas no coinciden.'],
            ['agreeTerms', 'required', 'requiredValue' => 1, 'message' => 'Debes aceptar los términos y condiciones.'],
            
            // Validación personalizada para evitar duplicados en Base de Datos
            ['username', 'validateUniqueness'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Usuario o Correo',
            'password' => 'Contraseña',
            'password_repeat' => 'Confirmar Contraseña',
            'agreeTerms' => 'Términos y Condiciones',
        ];
    }

    /**
     * Valida si el usuario o correo ya se encuentra registrado en el sistema.
     */
    public function validateUniqueness($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $exists = (new Query())
                ->from('user')
                ->where(['username' => $this->username])
                ->orWhere(['email' => $this->username])
                ->exists();

            if ($exists) {
                $this->addError($attribute, 'Este usuario o correo electrónico ya está registrado.');
            }
        }
    }

    /**
     * Procesa y guarda el registro del usuario en la base de datos MySQL.
     * @return bool si el usuario se guardó correctamente
     */
    public function register()
    {
        if (!$this->validate()) {
            return false;
        }

        $db = Yii::$app->db;
        
        // Identificar si la entrada es un correo electrónico o un nombre de usuario estándar
        $isEmail = filter_var($this->username, FILTER_VALIDATE_EMAIL);
        $usernameVal = $isEmail ? explode('@', $this->username)[0] : $this->username;
        $emailVal = $isEmail ? $this->username : $usernameVal . '@secureconnect.local';

        // Encriptar contraseña usando la librería nativa de seguridad de Yii2
        $passwordHash = Yii::$app->getSecurity()->generatePasswordHash($this->password);
        $authKey = Yii::$app->getSecurity()->generateRandomString(32);

        // Insertar directamente a la tabla 'user' con el rol por defecto 'Usuario'
        return $db->createCommand()->insert('user', [
            'username' => $usernameVal,
            'email' => $emailVal,
            'password_hash' => $passwordHash,
            'auth_key' => $authKey,
            'role' => 'Usuario', // Rol por defecto solicitado
            'status' => 10,       // Activo
        ])->execute();
    }
}