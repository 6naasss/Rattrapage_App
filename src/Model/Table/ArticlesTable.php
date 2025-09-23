<?php
// src/Model/Table/ArticlesTable.php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Utility\Text;
use Cake\Event\EventInterface;
use Cake\ORM\Entity;
use Cake\Validation\Validator;

class ArticlesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->addBehavior('Timestamp');


    }

    public function beforeSave(EventInterface $event, Entity $entity, \ArrayObject $options)
    {
        if ($entity->isNew() && !$entity->slug) {
            $entity->slug = substr(Text::slug($entity->title), 0, 191);
        }
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('title', ' titre requis')
            ->maxLength('title', 255, 'Le titre ne peut pas dépasser 255 caractères.')

            ->notEmptyString('body', 'Le contenu est requis.');

        return $validator;
    }
}
