<?php
    use yii\helpers\Html;
    /* @var $this yii\web\View */
    $this->title = 'Account Settings Help Page'; 
    $this->params['breadcrumbs'][] = ['label' => 'Account Settings', 'url' => ['help/logging-help'] ];
    $this->params['breadcrumbs'][] = $this->title;
    

?>

<div class="account-settings">
    <h1><?=Html::encode($this->title); ?></h1>

    <p>
        This section provides help regarding account settings. You can find information on how to update your profile, change your password, and manage your account preferences.
    </p>

    <div>
        <?= Html::a('How to login',['help/logging-help']); ?>
    </div>

</div>