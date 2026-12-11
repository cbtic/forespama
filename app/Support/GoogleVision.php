<?php

namespace App\Support;

use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Image;

/**
 * Text detection with google/cloud-vision v2.
 *
 * v1 offered ImageAnnotatorClient::textDetection($bytes); the v2 client only has
 * batchAnnotateImages(), so this helper builds that request and returns the same
 * RepeatedField of EntityAnnotation that textDetection()->getTextAnnotations() did.
 */
class GoogleVision
{
    public static function textAnnotations(string $imageBytes, string $keyFile)
    {
        $client = new ImageAnnotatorClient(['credentials' => $keyFile]);

        try {
            $request = (new BatchAnnotateImagesRequest())->setRequests([
                (new AnnotateImageRequest())
                    ->setImage((new Image())->setContent($imageBytes))
                    ->setFeatures([(new Feature())->setType(Type::TEXT_DETECTION)]),
            ]);

            $response = $client->batchAnnotateImages($request)->getResponses()[0];

            if ($response->hasError()) {
                throw new \RuntimeException($response->getError()->getMessage());
            }

            return $response->getTextAnnotations();
        } finally {
            $client->close();
        }
    }
}
