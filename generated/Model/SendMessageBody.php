<?php

declare(strict_types=1);

namespace TouchSms\ApiClient\Api\Model;

use TouchSms\ApiClient\Api\Runtime\AdditionalAndPatternProperties;
use TouchSms\ApiClient\Api\Runtime\AdditionalPropertiesInterface;

class SendMessageBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var list<OutboundMessage>|null
     */
    protected $messages;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * @return list<OutboundMessage>|null
     */
    public function getMessages(): ?array
    {
        return $this->messages;
    }

    /**
     * @param list<OutboundMessage>|null $messages
     */
    public function setMessages(?array $messages): self
    {
        $this->initialized['messages'] = true;
        $this->messages = $messages;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['messages' => ['messages', 'getMessages', 'setMessages']];
    }
}
