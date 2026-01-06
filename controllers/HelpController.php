<?php
   namespace app\controllers;

   use yii\web\Controller;

   class HelpController extends Controller{
    public function actionIndex(){
        return $this->render('index');
    }

    //adding a account-settings action
    public function actionAccountSettings(){
        return $this->render('account-settings');
    }
    //adding a logging-help action
    public function actionLoggingHelp(){
        return $this->render('logging-help');
    }

   }

?>