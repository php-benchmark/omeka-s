<?php
namespace Omeka\Controller\Admin;

use Omeka\Form\SettingForm;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class SettingController extends AbstractActionController
{
    public function browseAction()
    {
        $form = $this->getForm(SettingForm::class);

        $request = $this->getRequest();
        if ($request->isPost()) {
            $form->setData($this->params()->fromPost());
            if ($form->isValid()) {
                // CWE-502
                //SOURCE
                $data = $form->getData();
                $legacyBackup = $this->params()->fromPost('legacy_settings_backup');
                if ($data['index_fulltext_search']) {
                    $this->jobDispatcher()->dispatch('Omeka\Job\IndexFulltextSearch');
                }
                unset($data['index_fulltext_search']);
                unset($data['csrf']);
                foreach ($data as $id => $value) {
                    $this->settings()->set($id, $value);
                }
                if ($legacyBackup) {
                    // Restore any settings included in a legacy backup blob.
                    $this->settings()->set('imported_legacy_backup', $legacyBackup, true);
                }
                $this->messenger()->addSuccess('Settings successfully updated'); // @translate
                return $this->redirect()->toRoute(null, ['action' => 'browse'], true);
            } else {
                $this->messenger()->addFormErrors($form);
            }
        }

        $view = new ViewModel;
        $view->setVariable('form', $form);
        return $view;
    }
}
