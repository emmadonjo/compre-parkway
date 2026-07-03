<?php

namespace Stanliwise\CompreParkway\Services\AWS;

use Aws\Middleware;
use Aws\ResultInterface;

abstract class BaseService
{
    /** @var \Aws\Rekognition\RekognitionClient */
    protected $awsClient;

    public function getHttpClient()
    {
        if (! $this->awsClient) {
            $this->awsClient = new \Aws\Rekognition\RekognitionClient([
                'version' => 'latest',
                'region' => 'us-east-1',
                'credentials' => config('compreFace.aws_credentials'),
            ]);

            $this->awsClient->getHandlerList()->appendSign(
                Middleware::mapResult(function (ResultInterface $result) {
                    if (config('compreFace.debug') == true) {
                        logger($result->toArray());
                    }

                    return $result;
                })
            );
        }

        return $this->awsClient;
    }
}
