<?php

namespace App\Models\Traits;

trait HasCategories
{
    /**
     * Синхронизировать категории модели
     */
    public function syncCategories(?array $categoryIds): void
    {
        if (is_null($categoryIds)) {
            return;
        }

        $pivotModel = $this->getCategoryPivotModel();
        $foreignKey = $this->getCategoryForeignKey();

        // Удаляем старые связи
        $pivotModel::where($foreignKey, $this->id)->delete();

        // Создаём новые
        foreach ($categoryIds as $categoryId) {
            $pivotModel::create([
                'category_id' => $categoryId,
                $foreignKey => $this->id,
            ]);
        }
    }

    /**
     * Сохранить категории для новой модели (alias для syncCategories)
     */
    public function storeCategories(array $categoryIds): void
    {
        $this->syncCategories($categoryIds);
    }

    /**
     * Получить класс pivot-модели для категорий
     */
    abstract protected function getCategoryPivotModel(): string;

    /**
     * Получить имя foreign key для связи с категориями
     */
    abstract protected function getCategoryForeignKey(): string;
}
