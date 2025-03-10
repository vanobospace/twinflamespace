<?php

namespace App\Services;


use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class DataService
{

    public static function setUrlStatic($title)
    {

        $cyr = array('а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у',
            'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я',
            'А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У',
            'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я');
        $lat = array('a', 'b', 'v', 'g', 'd', 'e', 'e', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u',
            'f', 'h', 'ts', 'ch', 'sh', 'sht', 'i', 'y', 'y', 'e', 'yu', 'ya', 'A', 'B', 'V', 'G', 'D', 'E', 'E', 'Zh',
            'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U',
            'F', 'H', 'Ts', 'Ch', 'Sh', 'Sht', 'I', 'Y', 'Y', 'E', 'Yu', 'Ya');

        $url = str_replace($cyr, $lat, trim($title));

        $url = mb_strtolower(
            str_replace(
                [
                    ' ', '_', '`', '~', '!', '@', '#', '$', '%', '^',
                    '&', '*', '(', ')', '-', '=', '+', '[', ']', '\\',
                    '|', '/', '.', ',', '{', '}', '\'', '"', ';', ':',
                    '?', '<', '>', '№'
                ], '', $url));
        return $url;
    }

    public function getPopPost()
    {
        $pop_posts = Post::with(['user', 'numberViews'])->whereHas('numberViews', function ($query) {
            return $query->whereBetween('show_count_ip', [40, 10000]);
        })->get();
        return $this->setDateCreatedObjects($pop_posts);
    }

    public function setDateCreatedObjects($data)
    {
        $locale_time = setlocale(LC_TIME, 'ru_RU.UTF-8', 'Rus');
        foreach ($data as $item) {
            $item->date_created = $this->strf_time("%A, %B %d, %Y", strtotime($item->created_at), $locale_time);
        }
        return $data;
    }

    public function strf_time($format, $timestamp, $locale)
    {
        $date_str = strftime($format, $timestamp);
        if (strpos($locale, '1251') !== false) {
            return iconv('cp1251', 'utf-8', $date_str);
        } else {
            return $date_str;
        }
    }

    public function setDateCreateObject($data)
    {
        $locale_time = setlocale(LC_TIME, 'ru_RU.UTF-8', 'Rus');
        $data->date_created = $this->strf_time("%A, %B %d, %Y", strtotime($data->created_at), $locale_time);
        return $data;
    }

    /**
     * @param $request
     * @return mixed
     */
    public function requestToDb($request, $post = null)
    {

//        dd($post);
        if (is_null($post))
            $request['url'] = $this->setUrl($request['title']);
        $request['image'] = str_replace(url('/'), '', $request->image);
        $request['thumbnail'] = str_replace(url('/'), '', $request->thumbnail);
        $request['author_id'] = Auth::id();
        return $request;
    }

    /**
     * @param $title
     * @return false|mixed|string|string[]|null
     */

    public function setUrl($title)
    {

        $cyr = array('а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у',
            'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я',
            'А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У',
            'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я');
        $lat = array('a', 'b', 'v', 'g', 'd', 'e', 'e', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u',
            'f', 'h', 'ts', 'ch', 'sh', 'sht', 'i', 'y', 'y', 'e', 'yu', 'ya', 'A', 'B', 'V', 'G', 'D', 'E', 'E', 'Zh',
            'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U',
            'F', 'H', 'Ts', 'Ch', 'Sh', 'Sht', 'I', 'Y', 'Y', 'E', 'Yu', 'Ya');

        $url = str_replace($cyr, $lat, trim($title));

        $url = mb_strtolower(
            str_replace(
                [
                    ' ', '_', '`', '~', '!', '@', '#', '$', '%', '^',
                    '&', '*', '(', ')', '-', '=', '+', '[', ']', '\\',
                    '|', '/', '.', ',', '{', '}', '\'', '"', ';', ':',
                    '?', '<', '>', '№'
                ], '', $url));
        return $url;
    }


    /**
     * @param $data
     * @return mixed
     */
    public function requestToFront($data)
    {
        $data->image = url($data->image);
        $data->thumbnail = url($data->thumbnail);
        return $data;
    }

}
