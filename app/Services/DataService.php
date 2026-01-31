<?php

namespace App\Services;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DataService
{
    /**
     * Транслитерация кириллицы в латиницу для URL
     */
    public static function setUrl(string $title): string
    {
        $cyr = ['а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у',
            'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я',
            'А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У',
            'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я'];
        $lat = ['a', 'b', 'v', 'g', 'd', 'e', 'e', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u',
            'f', 'h', 'ts', 'ch', 'sh', 'sht', 'i', 'y', 'y', 'e', 'yu', 'ya', 'A', 'B', 'V', 'G', 'D', 'E', 'E', 'Zh',
            'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U',
            'F', 'H', 'Ts', 'Ch', 'Sh', 'Sht', 'I', 'Y', 'Y', 'E', 'Yu', 'Ya'];

        $url = str_replace($cyr, $lat, trim($title));

        return mb_strtolower(
            str_replace(
                [' ', '_', '`', '~', '!', '@', '#', '$', '%', '^',
                 '&', '*', '(', ')', '-', '=', '+', '[', ']', '\\',
                 '|', '/', '.', ',', '{', '}', '\'', '"', ';', ':',
                 '?', '<', '>', '№'],
                '',
                $url
            )
        );
    }

    public function getPopPost()
    {
        $pop_posts = Post::with(['user', 'numberViews'])->whereHas('numberViews', function ($query) {
            return $query->whereBetween('show_count_ip', [40, 10000]);
        })->get();

        return $this->setDateCreatedObjects($pop_posts);
    }

    /**
     * Форматирование даты создания для коллекции объектов
     */
    public function setDateCreatedObjects($data)
    {
        foreach ($data as $item) {
            $item->date_created = $this->formatDate($item->created_at);
        }
        return $data;
    }

    /**
     * Форматирование даты создания для одного объекта
     */
    public function setDateCreateObject($data)
    {
        $data->date_created = $this->formatDate($data->created_at);
        return $data;
    }

    /**
     * Форматирование даты с использованием Carbon (замена deprecated strftime)
     */
    protected function formatDate($date): string
    {
        return Carbon::parse($date)
            ->locale('ru')
            ->translatedFormat('l, F d, Y');
    }

    /**
     * Подготовка данных запроса для сохранения в БД
     */
    public function requestToDb($request, $post = null)
    {
        if (is_null($post)) {
            $request['url'] = self::setUrl($request['title']);
        }
        $request['image'] = str_replace(url('/'), '', $request->image);
        $request['thumbnail'] = str_replace(url('/'), '', $request->thumbnail);
        $request['author_id'] = Auth::id();

        return $request;
    }

    /**
     * Подготовка данных для отображения на фронтенде
     */
    public function requestToFront($data)
    {
        $data->image = url($data->image);
        $data->thumbnail = url($data->thumbnail);

        return $data;
    }
}
