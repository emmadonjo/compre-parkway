<?php

namespace Tests\Unit;

use Aws\CommandInterface;
use Aws\Result;
use GuzzleHttp\Promise\Create;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Stanliwise\CompreParkway\Adaptors\File\ImageFile;
use Stanliwise\CompreParkway\Exceptions\FaceDoesNotMatch;
use Stanliwise\CompreParkway\Facade\FaceTech;
use Tests\TestCase;

class FacialVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function mockSourceFaceDetected()
    {
        FaceTech::getFacialDetectionService()->getHttpClient()->getHandlerList()->setHandler(function (CommandInterface $cmd) {
            return Create::promiseFor(new Result([
                'FaceDetails' => [
                    ['Confidence' => 99.9],
                ],
            ]));
        });
    }

    public function test_same_user_face_can_be_compared()
    {
        $this->mockSourceFaceDetected();

        FaceTech::getFacialVerificationService()->getHttpClient()->getHandlerList()->setHandler(function (CommandInterface $cmd) {
            return Create::promiseFor(new Result([
                'SourceImageFace' => ['Confidence' => 99.9],
                'FaceMatches' => [
                    ['Similarity' => 99.9, 'Face' => ['Confidence' => 99.9]],
                ],
            ]));
        });

        $response = FaceTech::compareTwoFileImages(new ImageFile(base_path('Images/1.png')), new ImageFile(base_path('Images/8.jpg')));
        $this->assertIsArray($response);
    }

    public function test_two_difference_face_throws_error()
    {
        $this->expectException(FaceDoesNotMatch::class);

        $this->mockSourceFaceDetected();

        FaceTech::getFacialVerificationService()->getHttpClient()->getHandlerList()->setHandler(function (CommandInterface $cmd) {
            return Create::promiseFor(new Result([
                'SourceImageFace' => ['Confidence' => 99.9],
                'FaceMatches' => [],
            ]));
        });

        FaceTech::compareTwoFileImages(new ImageFile(base_path('Images/1.png')), new ImageFile(base_path('Images/3.jpeg')));
    }
}
