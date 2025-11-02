<?php

namespace PrestaShop\Module\OpConnect\Form;

use PrestaShop\PrestaShop\Core\Configuration\DataConfigurationInterface;
use PrestaShop\PrestaShop\Core\Form\FormDataProviderInterface;

class AccountDataProvider implements FormDataProviderInterface
{
    private $accountDataConfiguration;

    public function __construct(DataConfigurationInterface $accountDataConfiguration)
    {
        $this->accountDataConfiguration = $accountDataConfiguration;
    }

    public function getData()
    {
        return $this->accountDataConfiguration->getConfiguration();
    }

    public function setData(array $data)
    {
        return $this->accountDataConfiguration->updateConfiguration($data);
    }
}
