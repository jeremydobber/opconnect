<?php

namespace PrestaShop\Module\OpConnect\Form;

use PrestaShopBundle\Form\Admin\Type\TranslatorAwareType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;

class AccountDataForm extends TranslatorAwareType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add(
                'clientId',
                TextType::class,
                [
                    'label' => $this->trans('Client ID', 'Modules.Opconnect.Admin'),
                    'help' => $this->trans('You can find this in your OpenPanel dashboard', 'Modules.Opconnect.Admin'),
                    'required' => true,
                ]
            )
            ->add(
                'server_url',
                UrlType::class,
                [
                    'label' => $this->trans('Url of your OpenPanel instance', 'Modules.Opconnect.Admin'),
                    'help' => $this->trans('By default: %url%', 'Modules.Opconnect.Admin', ['%url%' => 'https://openpanel.dev/op1.js']),
                    'default_protocol' => 'https',
                    'invalid_message' => $this->trans('This doesn\'t seem to be a valid url!', 'Modules.Opconnect.Admin'),
                    'required' => false,
                ]
            );
    }
}
