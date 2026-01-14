<?php

namespace app\models;

use Faker\Provider\Payment;
use Yii;

/**
 * This is the model class for table "payment_status".
 *
 * @property int $id
 * @property string $title
 *
 * @property UserOrder[] $userOrders
 */
class PaymentStatus extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payment_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Title'),
        ];
    }

    /**
     * Gets query for [[UserOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserOrders()
    {
        return $this->hasMany(UserOrder::class, ['payment_status_id' => 'id']);
    }

    public static function getTitle($id) {
        return PaymentStatus::findOne($id)->title;
    }
}
