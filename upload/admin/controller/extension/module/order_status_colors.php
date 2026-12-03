<?php
class ControllerExtensionModuleOrderStatusColors extends Controller {
    private $error = array();

    public function index() {
        $this->load->language('extension/module/order_status_colors');
        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');
        $this->load->model('localisation/order_status');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_setting_setting->editSetting('module_order_status_colors', $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
        }

        $data['heading_title'] = $this->language->get('heading_title');
        $data['text_edit'] = $this->language->get('text_edit');
        $data['text_enabled'] = $this->language->get('text_enabled');
        $data['text_disabled'] = $this->language->get('text_disabled');
        $data['text_status_name'] = $this->language->get('text_status_name');
        $data['text_color'] = $this->language->get('text_color');
        $data['text_help'] = $this->language->get('text_help');
        $data['text_white_default'] = $this->language->get('text_white_default');

        $data['entry_status'] = $this->language->get('entry_status');
        $data['entry_colors'] = $this->language->get('entry_colors');

        $data['button_save'] = $this->language->get('button_save');
        $data['button_cancel'] = $this->language->get('button_cancel');

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/module/order_status_colors', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['action'] = $this->url->link('extension/module/order_status_colors', 'user_token=' . $this->session->data['user_token'], true);
        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

        if (isset($this->request->post['module_order_status_colors_status'])) {
            $data['module_order_status_colors_status'] = $this->request->post['module_order_status_colors_status'];
        } else {
            $data['module_order_status_colors_status'] = $this->config->get('module_order_status_colors_status');
        }

        if (isset($this->request->post['module_order_status_colors_colors'])) {
            $data['module_order_status_colors_colors'] = $this->request->post['module_order_status_colors_colors'];
        } else {
            $colors = $this->config->get('module_order_status_colors_colors');
            $data['module_order_status_colors_colors'] = is_array($colors) ? $colors : array();
        }

        $data['order_statuses'] = $this->model_localisation_order_status->getOrderStatuses();

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/module/order_status_colors', $data));
    }

    public function install() {
        $this->load->model('user/user_group');

        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'extension/module/order_status_colors');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'extension/module/order_status_colors');
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/module/order_status_colors')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if (isset($this->request->post['module_order_status_colors_colors']) && is_array($this->request->post['module_order_status_colors_colors'])) {
            foreach ($this->request->post['module_order_status_colors_colors'] as $order_status_id => $color) {
                $color = trim($color);
                if ($color !== '' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                    $this->error['warning'] = $this->language->get('error_color');
                    break;
                }
            }
        }

        return !$this->error;
    }
}
