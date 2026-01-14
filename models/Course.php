<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "course".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $hours
 * @property string $start_date
 * @property string $end_date
 * @property float $price
 * @property string $img
 *
 * @property UserOrder[] $userOrders
 * @property Video[] $videos
 */
class Course extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description', 'hours', 'start_date', 'end_date', 'price', 'img'], 'required'],
            [['hours'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['price'], 'number'],
            [['title', 'description', 'img'], 'string', 'max' => 255],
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
            'description' => Yii::t('app', 'Description'),
            'hours' => Yii::t('app', 'Hours'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'price' => Yii::t('app', 'Price'),
            'img' => Yii::t('app', 'Img'),
        ];
    }

    /**
     * Gets query for [[UserOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserOrders()
    {
        return $this->hasMany(UserOrder::class, ['course_id' => 'id']);
    }

    /**
     * Gets query for [[Videos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideos()
    {
        return $this->hasMany(Video::class, ['course_id' => 'id']);
    }

    public static function getTitle()
    {
        return self::find()->select('title')->indexBy('id')->column();
    }

    public static function getTitleId($id)
    {
        return self::findOne($id)->title;
    }
}
