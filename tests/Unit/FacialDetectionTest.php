<?php

namespace Tests\Unit;

use Aws\CommandInterface;
use Aws\Result;
use GuzzleHttp\Promise\Create;
use Stanliwise\CompreParkway\Adaptors\File\ImageFile;
use Stanliwise\CompreParkway\Exceptions\NoFaceWasDetected;
use Stanliwise\CompreParkway\Facade\FaceTech;
use Tests\TestCase;

class FacialDetectionTest extends TestCase
{
    public function test_a_user_cannot_use_an_image_with_no_face()
    {
        $this->expectException(NoFaceWasDetected::class);

        FaceTech::getFacialDetectionService()->getHttpClient()->getHandlerList()->setHandler(function (CommandInterface $cmd) {
            return Create::promiseFor(new Result(['FaceDetails' => []]));
        });

        FaceTech::detectFileImage(new ImageFile(base_path('Images/7.jpeg')));
    }

    public function test_face_detection_works_with_image_with_face()
    {
        FaceTech::getFacialDetectionService()->getHttpClient()->getHandlerList()->setHandler(function (CommandInterface $cmd) {
            return Create::promiseFor(new Result([
                'FaceDetails' => [
                    ['Confidence' => 99.9],
                ],
            ]));
        });

        $response = FaceTech::detectFileImage(new ImageFile(base_path('Images/1.png')));
        $this->assertIsArray($response);
    }
}
