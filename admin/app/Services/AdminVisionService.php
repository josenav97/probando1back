<?php
namespace App\Services;

use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Likelihood;

class AdminVisionService
{
    public static function analyzeAndExtractText($path)
    {
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . storage_path('app/google/vision-key.json'));

        $client = new ImageAnnotatorClient();
        $image = file_get_contents($path);

        $safe = $client->safeSearchDetection($image)->getSafeSearchAnnotation();

        $adult = Likelihood::name($safe->getAdult());
        $violence = Likelihood::name($safe->getViolence());

        if (in_array($adult, ['LIKELY', 'VERY_LIKELY']) || in_array($violence, ['LIKELY', 'VERY_LIKELY'])) {
            return ['safe' => false, 'reason' => $adult === 'VERY_LIKELY' ? 'adult' : 'violence'];
        }

        $text = $client->textDetection($image)->getTextAnnotations();
        $fullText = count($text) ? $text[0]->getDescription() : '';

        $client->close();

        return ['safe' => true, 'text' => $fullText];
    }
}
