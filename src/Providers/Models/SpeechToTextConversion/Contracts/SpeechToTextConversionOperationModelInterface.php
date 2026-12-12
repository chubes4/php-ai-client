<?php

declare(strict_types=1);

namespace WordPress\AiClient\Providers\Models\SpeechToTextConversion\Contracts;

use WordPress\AiClient\Messages\DTO\Message;
use WordPress\AiClient\Operations\DTO\GenerativeAiOperation;

/**
 * Interface for models that support asynchronous speech-to-text conversion operations.
 *
 * @since n.e.x.t
 */
interface SpeechToTextConversionOperationModelInterface
{
    /**
     * Creates a speech-to-text conversion operation.
     *
     * @since n.e.x.t
     *
     * @param list<Message> $prompt Messages containing an audio file part to transcribe.
     * @return GenerativeAiOperation The initiated operation, whose result contains text candidates on success.
     */
    public function convertSpeechToTextOperation(array $prompt): GenerativeAiOperation;
}
