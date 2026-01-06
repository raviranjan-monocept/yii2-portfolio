<?php
    use yii\helpers\Html;
   $this->title = 'Help Page';

   $this->params['breadcrumbs'][] = $this->title;

?>
   <div class="help-index">
       <h1><?= Html::encode($this->title); ?></h1>

       <p>
           This is the help page. Here you can find information and assistance regarding the application.
       </p>

</div>