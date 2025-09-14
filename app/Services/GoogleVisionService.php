namespace App\Services;

use Google\Cloud\Vision\V1\ImageAnnotatorClient;

class GoogleVisionService
{
    public static function analyze($path)
    {
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . storage_path('app/google/vision-key.json'));

        $imageAnnotator = new ImageAnnotatorClient();

        $image = file_get_contents($path);
        $response = $imageAnnotator->safeSearchDetection($image);
        $safe = $response->getSafeSearchAnnotation();

        $imageAnnotator->close();

        $likelihood = \Google\Cloud\Vision\V1\Likelihood::name($safe->getAdult());

        if (in_array($likelihood, ['LIKELY', 'VERY_LIKELY'])) {
            return ['safe' => false, 'reason' => 'adult'];
        }

        if (in_array(\Google\Cloud\Vision\V1\Likelihood::name($safe->getViolence()), ['LIKELY', 'VERY_LIKELY'])) {
            return ['safe' => false, 'reason' => 'violence'];
        }

        return ['safe' => true];
    }
}
