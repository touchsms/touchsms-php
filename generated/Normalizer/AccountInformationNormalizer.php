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

class AccountInformationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \TouchSms\ApiClient\Api\Model\AccountInformation::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \TouchSms\ApiClient\Api\Model\AccountInformation::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \TouchSms\ApiClient\Api\Model\AccountInformation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('credits', $data) && \is_int($data['credits'])) {
            $data['credits'] = (float) $data['credits'];
        }
        if (\array_key_exists('id', $data) && null !== $data['id']) {
            $object->setId($data['id']);
            unset($data['id']);
        } elseif (\array_key_exists('id', $data) && null === $data['id']) {
            $object->setId(null);
            unset($data['id']);
        }
        if (\array_key_exists('firstname', $data) && null !== $data['firstname']) {
            $object->setFirstname($data['firstname']);
            unset($data['firstname']);
        } elseif (\array_key_exists('firstname', $data) && null === $data['firstname']) {
            $object->setFirstname(null);
            unset($data['firstname']);
        }
        if (\array_key_exists('surname', $data) && null !== $data['surname']) {
            $object->setSurname($data['surname']);
            unset($data['surname']);
        } elseif (\array_key_exists('surname', $data) && null === $data['surname']) {
            $object->setSurname(null);
            unset($data['surname']);
        }
        if (\array_key_exists('email', $data) && null !== $data['email']) {
            $object->setEmail($data['email']);
            unset($data['email']);
        } elseif (\array_key_exists('email', $data) && null === $data['email']) {
            $object->setEmail(null);
            unset($data['email']);
        }
        if (\array_key_exists('mobile', $data) && null !== $data['mobile']) {
            $object->setMobile($data['mobile']);
            unset($data['mobile']);
        } elseif (\array_key_exists('mobile', $data) && null === $data['mobile']) {
            $object->setMobile(null);
            unset($data['mobile']);
        }
        if (\array_key_exists('credits', $data) && null !== $data['credits']) {
            $object->setCredits($data['credits']);
            unset($data['credits']);
        } elseif (\array_key_exists('credits', $data) && null === $data['credits']) {
            $object->setCredits(null);
            unset($data['credits']);
        }
        if (\array_key_exists('settings', $data) && null !== $data['settings']) {
            $values = new \TouchSms\ApiClient\Api\Runtime\JsonObject();
            foreach ($data['settings'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setSettings($values);
            unset($data['settings']);
        } elseif (\array_key_exists('settings', $data) && null === $data['settings']) {
            $object->setSettings(null);
            unset($data['settings']);
        }
        foreach ($data as $key_1 => $value_1) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_1;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('id') && null !== $data->getId()) {
            $dataArray['id'] = $data->getId();
        }
        if ($data->isInitialized('firstname') && null !== $data->getFirstname()) {
            $dataArray['firstname'] = $data->getFirstname();
        }
        if ($data->isInitialized('surname') && null !== $data->getSurname()) {
            $dataArray['surname'] = $data->getSurname();
        }
        if ($data->isInitialized('email') && null !== $data->getEmail()) {
            $dataArray['email'] = $data->getEmail();
        }
        if ($data->isInitialized('mobile') && null !== $data->getMobile()) {
            $dataArray['mobile'] = $data->getMobile();
        }
        if ($data->isInitialized('credits') && null !== $data->getCredits()) {
            $dataArray['credits'] = $data->getCredits();
        }
        if ($data->isInitialized('settings') && null !== $data->getSettings()) {
            $values = new \TouchSms\ApiClient\Api\Runtime\JsonObject();
            foreach ($data->getSettings() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['settings'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_1) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_1;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\TouchSms\ApiClient\Api\Model\AccountInformation::class => false];
    }
}
