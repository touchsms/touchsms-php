<?php

declare(strict_types=1);

namespace TouchSms\ApiClient\Api\Normalizer;

use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use TouchSms\ApiClient\Api\Runtime\Normalizer\CheckArray;
use TouchSms\ApiClient\Api\Runtime\Normalizer\ValidatorTrait;

class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;
    protected $normalizers = [
        \TouchSms\ApiClient\Api\Model\OutboundMessage::class => OutboundMessageNormalizer::class,

        \TouchSms\ApiClient\Api\Model\OutboundMessageResponse::class => OutboundMessageResponseNormalizer::class,

        \TouchSms\ApiClient\Api\Model\OutboundMessageResponseMeta::class => OutboundMessageResponseMetaNormalizer::class,

        \TouchSms\ApiClient\Api\Model\OutboundMessageError::class => OutboundMessageErrorNormalizer::class,

        \TouchSms\ApiClient\Api\Model\SendMessageBody::class => SendMessageBodyNormalizer::class,

        \TouchSms\ApiClient\Api\Model\AccountInformation::class => AccountInformationNormalizer::class,

        \TouchSms\ApiClient\Api\Model\V2SmsPostResponse200::class => V2SmsPostResponse200Normalizer::class,

        \TouchSms\ApiClient\Api\Model\V2SmsPostResponse200Data::class => V2SmsPostResponse200DataNormalizer::class,

        \TouchSms\ApiClient\Api\Model\V2SmsDryPostResponse200::class => V2SmsDryPostResponse200Normalizer::class,

        \TouchSms\ApiClient\Api\Model\V2SmsDryPostResponse200Data::class => V2SmsDryPostResponse200DataNormalizer::class,

        \TouchSms\ApiClient\Api\Model\V2AccountGetResponse200::class => V2AccountGetResponse200Normalizer::class,

        \Jane\Component\JsonSchemaRuntime\Reference::class => \TouchSms\ApiClient\Api\Runtime\Normalizer\ReferenceNormalizer::class,
    ];
    protected $normalizersCache = [];

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \array_key_exists($type, $this->normalizers);
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \array_key_exists(\get_class($data), $this->normalizers);
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[\get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);

        return $normalizer->normalize($data, $format, $context);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);

        return $denormalizer->denormalize($data, $type, $format, $context);
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, \count($this->normalizers), false));
    }

    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }

    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = new $normalizerClass();
        $normalizer->setNormalizer($this->normalizer);
        $normalizer->setDenormalizer($this->denormalizer);
        $this->normalizersCache[$normalizerClass] = $normalizer;

        return $normalizer;
    }
}
