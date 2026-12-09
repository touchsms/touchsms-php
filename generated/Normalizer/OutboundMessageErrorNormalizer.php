<?php

declare(strict_types=1);

namespace TouchSms\ApiClient\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use TouchSms\ApiClient\Api\Runtime\Normalizer\CheckArray;
use TouchSms\ApiClient\Api\Runtime\Normalizer\ValidatorTrait;

class OutboundMessageErrorNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \TouchSms\ApiClient\Api\Model\OutboundMessageError::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \TouchSms\ApiClient\Api\Model\OutboundMessageError::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \TouchSms\ApiClient\Api\Model\OutboundMessageError();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data) && null !== $data['status']) {
            $object->setStatus($data['status']);
            unset($data['status']);
        } elseif (\array_key_exists('status', $data) && null === $data['status']) {
            $object->setStatus(null);
            unset($data['status']);
        }
        if (\array_key_exists('to', $data) && null !== $data['to']) {
            $object->setTo($data['to']);
            unset($data['to']);
        } elseif (\array_key_exists('to', $data) && null === $data['to']) {
            $object->setTo(null);
            unset($data['to']);
        }
        if (\array_key_exists('from', $data) && null !== $data['from']) {
            $object->setFrom($data['from']);
            unset($data['from']);
        } elseif (\array_key_exists('from', $data) && null === $data['from']) {
            $object->setFrom(null);
            unset($data['from']);
        }
        if (\array_key_exists('body', $data) && null !== $data['body']) {
            $object->setBody($data['body']);
            unset($data['body']);
        } elseif (\array_key_exists('body', $data) && null === $data['body']) {
            $object->setBody(null);
            unset($data['body']);
        }
        if (\array_key_exists('campaign', $data) && null !== $data['campaign']) {
            $object->setCampaign($data['campaign']);
            unset($data['campaign']);
        } elseif (\array_key_exists('campaign', $data) && null === $data['campaign']) {
            $object->setCampaign(null);
            unset($data['campaign']);
        }
        if (\array_key_exists('metadata', $data) && null !== $data['metadata']) {
            $values = new \TouchSms\ApiClient\Api\Runtime\JsonObject();
            foreach ($data['metadata'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setMetadata($values);
            unset($data['metadata']);
        } elseif (\array_key_exists('metadata', $data) && null === $data['metadata']) {
            $object->setMetadata(null);
            unset($data['metadata']);
        }
        if (\array_key_exists('media', $data) && null !== $data['media']) {
            $values_1 = new \TouchSms\ApiClient\Api\Runtime\JsonObject();
            foreach ($data['media'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->setMedia($values_1);
            unset($data['media']);
        } elseif (\array_key_exists('media', $data) && null === $data['media']) {
            $object->setMedia(null);
            unset($data['media']);
        }
        if (\array_key_exists('reference', $data) && null !== $data['reference']) {
            $object->setReference($data['reference']);
            unset($data['reference']);
        } elseif (\array_key_exists('reference', $data) && null === $data['reference']) {
            $object->setReference(null);
            unset($data['reference']);
        }
        if (\array_key_exists('date', $data) && null !== $data['date']) {
            $object->setDate($data['date']);
            unset($data['date']);
        } elseif (\array_key_exists('date', $data) && null === $data['date']) {
            $object->setDate(null);
            unset($data['date']);
        }
        if (\array_key_exists('error_code', $data) && null !== $data['error_code']) {
            $object->setErrorCode($data['error_code']);
            unset($data['error_code']);
        } elseif (\array_key_exists('error_code', $data) && null === $data['error_code']) {
            $object->setErrorCode(null);
            unset($data['error_code']);
        }
        if (\array_key_exists('error_help', $data) && null !== $data['error_help']) {
            $object->setErrorHelp($data['error_help']);
            unset($data['error_help']);
        } elseif (\array_key_exists('error_help', $data) && null === $data['error_help']) {
            $object->setErrorHelp(null);
            unset($data['error_help']);
        }
        foreach ($data as $key_2 => $value_2) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_2;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('status') && null !== $data->getStatus()) {
            $dataArray['status'] = $data->getStatus();
        }
        $dataArray['to'] = $data->getTo();
        $dataArray['from'] = $data->getFrom();
        $dataArray['body'] = $data->getBody();
        if ($data->isInitialized('campaign') && null !== $data->getCampaign()) {
            $dataArray['campaign'] = $data->getCampaign();
        }
        if ($data->isInitialized('metadata') && null !== $data->getMetadata()) {
            $values = new \TouchSms\ApiClient\Api\Runtime\JsonObject();
            foreach ($data->getMetadata() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['metadata'] = $values;
        }
        if ($data->isInitialized('media') && null !== $data->getMedia()) {
            $values_1 = new \TouchSms\ApiClient\Api\Runtime\JsonObject();
            foreach ($data->getMedia() as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $dataArray['media'] = $values_1;
        }
        if ($data->isInitialized('reference') && null !== $data->getReference()) {
            $dataArray['reference'] = $data->getReference();
        }
        if ($data->isInitialized('date') && null !== $data->getDate()) {
            $dataArray['date'] = $data->getDate();
        }
        $dataArray['error_code'] = $data->getErrorCode();
        if ($data->isInitialized('errorHelp') && null !== $data->getErrorHelp()) {
            $dataArray['error_help'] = $data->getErrorHelp();
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_2) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_2;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\TouchSms\ApiClient\Api\Model\OutboundMessageError::class => false];
    }
}
