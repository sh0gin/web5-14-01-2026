<?php

use app\models\Course;
use app\models\PaymentStatus;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\VarDumper;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>
    <?= Html::dropDownList('lost', Yii::$app->request->get()['course_id'] ?? null, Course::getTitle(), ['class' => 'form-control fs-2', 'prompt' => 'Выберите курс', 'id' => 'choise-set']) ?>

    <table class="table table-striped table-hover align-middle fs-5">
        <thead class="table-light">
            <tr>
                <th>Email</th>
                <th>Имя</th>
                <th>Курс</th>
                <th>Дата записи</th>
                <th>Статус оплаты</th>
                <th>Сертификата</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($dataProvider->models as $value) {
            ?>
            <tr>
                <td><?= $value['email'] ?></td>
                <td><?= $value['name'] ?></td>
                <td><?= Course::getTitleId($value['course_id']) ?></td>
                <td><?= $value['created_at'] ?></td>
                <td><?= PaymentStatus::getTitle($value['payment_status_id']) ?></td>
                <td><?= Course::findOne($value['course_id'])->end_date < date('d-m-Y') ?
                Html::a('Сертификат', ['user/sert', 'course_id' => $value['course_id'], 'user_id' => $value['user']], ['class' => 'btn btn-success']) 
                :
                "Сертификат недоступен"
                ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php Pjax::end(); ?>

</div>

<?php

$this->registerJsFile(
    'js/index.js',
    ['depends' => [yii\web\JqueryAsset::class]]
)

?>