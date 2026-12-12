<?php

declare(strict_types=1);

namespace WordPress\AiClient\Tests\mocks;

use WordPress\AiClient\Messages\DTO\MessagePart;
use WordPress\AiClient\Messages\DTO\ModelMessage;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;
use WordPress\AiClient\Providers\Models\SpeechToTextConversion\Contracts\SpeechToTextConversionModelInterface;
use WordPress\AiClient\Results\DTO\Candidate;
use WordPress\AiClient\Results\DTO\GenerativeAiResult;
use WordPress\AiClient\Results\DTO\TokenUsage;
use WordPress\AiClient\Results\Enums\FinishReasonEnum;

/**
 * Mock model that returns a fixed transcription for testing.
 *
 * @since n.e.x.t
 */
class MockSpeechToTextConversionModel extends MockModel implements SpeechToTextConversionModelInterface
{
    /**
     * Creates metadata for the mock transcription model.
     *
     * @since n.e.x.t
     *
     * @return ModelMetadata The mock model metadata.
     */
    public static function createMetadata(): ModelMetadata
    {
        return new ModelMetadata(
            'mock-transcription',
            'Mock Transcription',
            [CapabilityEnum::speechToTextConversion()],
            [
                new SupportedOption(OptionEnum::inputModalities(), [['audio']]),
                new SupportedOption(OptionEnum::inputMimeType(), ['audio/mpeg']),
                new SupportedOption(OptionEnum::inputLanguage(), ['en']),
                new SupportedOption(OptionEnum::outputModalities(), [['text']]),
            ]
        );
    }

    /**
     * {@inheritDoc}
     *
     * @since n.e.x.t
     */
    public function convertSpeechToTextResult(array $prompt): GenerativeAiResult
    {
        $message = new ModelMessage([new MessagePart('A mock transcript.')]);

        return new GenerativeAiResult(
            'mock-transcript',
            [new Candidate($message, FinishReasonEnum::stop())],
            new TokenUsage(0, 0, 0),
            $this->providerMetadata(),
            $this->metadata()
        );
    }
}
