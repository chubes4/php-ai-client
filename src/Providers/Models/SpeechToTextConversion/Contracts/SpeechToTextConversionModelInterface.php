<?php

declare(strict_types=1);

namespace WordPress\AiClient\Providers\Models\SpeechToTextConversion\Contracts;

use WordPress\AiClient\Messages\DTO\Message;
use WordPress\AiClient\Results\DTO\GenerativeAiResult;

/**
 * Interface for models that support synchronous speech-to-text conversion.
 *
 * @since n.e.x.t
 */
interface SpeechToTextConversionModelInterface
{
    /**
     * Converts speech audio to text.
     *
     * @since n.e.x.t
     *
     * @param list<Message> $prompt Messages containing an audio file part to transcribe.
     * @return GenerativeAiResult The result containing text candidates.
     */
    public function convertSpeechToTextResult(array $prompt): GenerativeAiResult;
}
