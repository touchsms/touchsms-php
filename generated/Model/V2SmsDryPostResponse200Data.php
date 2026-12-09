<?php

declare(strict_types=1);

namespace TouchSms\ApiClient\Api\Model;

use TouchSms\ApiClient\Api\Runtime\AdditionalAndPatternProperties;
use TouchSms\ApiClient\Api\Runtime\AdditionalPropertiesInterface;

class V2SmsDryPostResponse200Data implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var list<OutboundMessageResponse>|null
     */
    protected $messages;
    /**
     * @var list<OutboundMessageError>|null
     */
    protected $errors;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * @return list<OutboundMessageResponse>|null
     */
    public function getMessages(): ?array
    {
        return $this->messages;
    }

    /**
     * @param list<OutboundMessageResponse>|null $messages
     */
    public function setMessages(?array $messages): self
    {
        $this->initialized['messages'] = true;
        $this->messages = $messages;

        return $this;
    }

    /**
     * @return list<OutboundMessageError>|null
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * @param list<OutboundMessageError>|null $errors
     */
    public function setErrors(?array $errors): self
    {
        $this->initialized['errors'] = true;
        $this->errors = $errors;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['messages' => ['messages', 'getMessages', 'setMessages'], 'errors' => ['errors', 'getErrors', 'setErrors']];
    }
}
