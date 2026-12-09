<?php

declare(strict_types=1);

namespace TouchSms\ApiClient\Api\Model;

use TouchSms\ApiClient\Api\Runtime\AdditionalAndPatternProperties;
use TouchSms\ApiClient\Api\Runtime\AdditionalPropertiesInterface;

class V2AccountGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var AccountInformation|null
     */
    protected $data;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    public function getData(): ?AccountInformation
    {
        return $this->data;
    }

    public function setData(?AccountInformation $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['data' => ['data', 'getData', 'setData']];
    }
}
