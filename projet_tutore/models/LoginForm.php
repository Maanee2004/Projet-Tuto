<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Formulaire de connexion
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = false;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'username' => 'Nom d\'utilisateur',
            'password' => 'Mot de passe',
            'rememberMe' => 'Se souvenir de moi',
        ];
    }

    /**
     * Valide le mot de passe
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Nom d\'utilisateur ou mot de passe incorrect.');
            }
        }
    }

    /**
     * Connexion de l'utilisateur
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600*24*30 : 0);
        }
        return false;
    }

    /**
     * Trouve l'utilisateur par nom d'utilisateur
     */
    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }
}
