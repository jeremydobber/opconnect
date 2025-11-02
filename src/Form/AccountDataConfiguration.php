<?php

namespace PrestaShop\Module\OpConnect\Form;

use PrestaShop\PrestaShop\Core\Configuration\DataConfigurationInterface;
use PrestaShop\PrestaShop\Core\ConfigurationInterface;
use Symfony\Component\Validator\Constraints as Assert;

final class AccountDataConfiguration implements DataConfigurationInterface
{
    public const OPCONNECT_CLIENT_ID = 'OPCONNECT_CLIENT_ID';
    public const OPCONNECT_SERVER_URL = 'OPCONNECT_SERVER_URL';

    /** var ConfigurationInterface */
    private $configuration;

    public function __construct(ConfigurationInterface $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getConfiguration(): array
    {
        $return = [];

        $return['clientId'] = $this->configuration->get(static::OPCONNECT_CLIENT_ID);
        $return['server_url'] = $this->configuration->get(static::OPCONNECT_SERVER_URL);

        return $return;
    }

    public function updateConfiguration($configuration): array
    {
        $errors = [];

        if ($this->validateConfiguration($configuration)) {
            $this->configuration->set(static::OPCONNECT_CLIENT_ID, $configuration['clientId']);

            $configuration['server_url'] ? $this->configuration->set(static::OPCONNECT_SERVER_URL, $configuration['server_url']) : $this->configuration->set(static::OPCONNECT_SERVER_URL, 'https://openpanel.dev/op1.js');
        }

        return $errors;
    }

    public function validateConfiguration($configuration): bool
    {
        if (isset($configuration['clientId'])) {
            $pattern = '/^[a-z,0-9]{8}-([a-z,0-9]{4}-){3}[a-z,0-9]{12}$/';
            if (preg_match($pattern, $configuration['clientId'])) {
                return true;
            };
        };

        return false;
    }
}
