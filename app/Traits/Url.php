<?php
namespace App\Traits;

trait Url
{
    /**
     * @param string $url
     * @return string
     */
    public function embedUrl(string $url)
    {
        try
        {
            $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
            $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';
       
           if (preg_match($longUrlRegex, $url, $matches)) {
               $youtube_id = $matches[count($matches) - 1];
            //    dd($youtube_id);
           }
       
           if (preg_match($shortUrlRegex, $url, $matches)) {
               $youtube_id = $matches[count($matches) - 1];
             //  dd($youtube_id);
           }
           return 'https://www.youtube.com/embed/' . $youtube_id ;
        } catch (\Exception $e) {
            //PHP exception
            \Log::error($e->getMessage(), [
                'file' => 'App\Traits\Url',
                'stack' => $e->getTraceAsString(),
            ]);
        }
    }

    public function uniqueDigit(string $url)
    {
        try
        {
           $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
           $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';
           $liveUrlRegex = '/youtube.com\/((?:live)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';
           // $youtube_id='';
       
           if (preg_match($longUrlRegex, $url, $matches)) {
               $youtube_id = $matches[count($matches) - 1];
               // dd($youtube_id);
           }
       
           if (preg_match($shortUrlRegex, $url, $matches)) {
               $youtube_id = $matches[count($matches) - 1];
              // dd($youtube_id);
           }
           if (preg_match($liveUrlRegex, $url, $matches)) {
               $youtube_id = $matches[count($matches) - 1];
              // dd($youtube_id);
           }
           //dd($youtube_id);
           return $youtube_id;
        } catch (\Exception $e) {
            //PHP exception
            \Log::error($e->getMessage(), [
                'file' => 'App\Traits\Url',
                'stack' => $e->getTraceAsString(),
            ]);
        }
    }
}