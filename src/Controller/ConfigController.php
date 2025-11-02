<?php

namespace PrestaShop\Module\OpConnect\Controller;

use PrestaShop\PrestaShop\Core\Form\FormHandlerInterface;
use PrestaShopBundle\Controller\Admin\PrestaShopAdminController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ConfigController extends PrestaShopAdminController
{
    public function index(
        Request $request,
        #[Autowire(service: 'prestashop.module.opconnect.form.accountdata_form_handler')]
        FormHandlerInterface $accountDataHandler,
    ): Response {
        $accountDataForm = $accountDataHandler->getForm();
        $accountDataForm->handleRequest($request);

        if ($accountDataForm->isSubmitted() && $accountDataForm->isValid()) {
            $errors = $accountDataHandler->save($accountDataForm->getData());

            if (empty($errors)) {
                $this->addFlash('success', $this->trans('Successful update.', [], 'Admin.Notifications.Success'));

                return $this->redirectToRoute('opconnect_config');
            }

            $this->addFlashErrors($errors);
        }

        return $this->render('@Modules/opconnect/views/templates/admin/opconnect-config.html.twig', [
            'AccountDataForm' => $accountDataForm->createView(),
        ]);
    }
}
