<?php

namespace App\Controller;

use App\Core\Csrf;
use App\Core\View;
use App\Model\CartService;
use App\Model\CheckoutData;
use App\Model\PageData;
use App\Repository\DeliveryMethodRepository;
use App\Repository\OrderRepository;
use App\Service\OrderService;
use App\Validator\OrderValidator;
use RuntimeException;

class CheckoutController
{
    private View $view;
    private PageData $pages;
    private CartService $cart;
    private DeliveryMethodRepository $deliveryMethods;
    private OrderService $orderService;
    private OrderRepository $orders;

    public function __construct(
        View $view,
        PageData $pages,
        CartService $cart,
        DeliveryMethodRepository $deliveryMethods,
        OrderService $orderService,
        OrderRepository $orders
    ) {
        $this->view = $view;
        $this->pages = $pages;
        $this->cart = $cart;
        $this->deliveryMethods = $deliveryMethods;
        $this->orderService = $orderService;
        $this->orders = $orders;
    }

    // GET /checkout - пустая форма
    public function show(): void
    {
        if ($this->cart->isEmpty()) {
            $this->flash('error', 'Корзина пуста, оформлять нечего');
            $this->redirect('/cart');
        }

        $this->renderForm([], ['delivery' => 'pickup']);
    }

    // POST /checkout - проверка формы и создание заказа
    public function submit(): void
    {
        if ($this->cart->isEmpty()) {
            $this->flash('error', 'Корзина пуста, оформлять нечего');
            $this->redirect('/cart');
        }

        if (!Csrf::check($_POST['_token'] ?? null)) {
            http_response_code(403);
            $this->renderForm(['form' => 'Страница устарела. Отправьте форму ещё раз.'], $this->oldInput());
            return;
        }

        try {
            $validator = new OrderValidator($this->deliveryMethods->all());
            $input = $validator->normalize($_POST);
            $errors = $validator->validate($input);

            if ($errors !== []) {
                // ошибки - нормальный сценарий: возвращаем форму с введёнными значениями
                http_response_code(422);
                $this->renderForm($errors, $input);
                return;
            }

            // объект создаём только когда ошибок нет
            $data = new CheckoutData($input['name'], $input['email'], $input['delivery'], $input['address'], $input['comment']);
            if (!$this->deliveryMethods->find($data->delivery)->needsAddress()) {
                $data->address = ''; // при самовывозе адрес не храним
            }

            $order = $this->orderService->create($data, $this->cart);
        } catch (RuntimeException $e) {
            http_response_code(500);
            $this->renderForm(['form' => 'Не удалось оформить заказ: ' . $e->getMessage()], $this->oldInput());
            return;
        }

        // в сессии храним только номер заказа, чтобы показать подтверждение
        $_SESSION['last_order_id'] = $order->id;
        $this->flash('success', 'Заказ оформлен');
        $this->redirect('/checkout/success');
    }

    // GET /checkout/success
    public function success(): void
    {
        $id = $_SESSION['last_order_id'] ?? null;
        $order = null;

        try {
            $order = is_int($id) ? $this->orders->find($id) : null;
        } catch (RuntimeException $e) {
            $order = null;
        }

        if ($order === null) {
            $this->redirect('/catalog');
        }

        // выводим только номер, состав, сумму и доставку, без email и адреса
        $this->view->render('checkout/success', [
            'title' => 'Заказ оформлен',
            'storeName' => $this->pages->load()['store_name'],
            'order' => $order,
        ]);
    }

    private function renderForm(array $errors, array $old): void
    {
        $this->view->render('checkout/form', [
            'title' => 'Оформление заказа',
            'storeName' => $this->pages->load()['store_name'],
            'errors' => $errors,
            'old' => $old,
            'deliveryMethods' => $this->deliveryMethods->all(),
            'lines' => $this->cart->lines(),
            'itemsTotal' => CartService::formatPrice($this->cart->total()),
            'token' => Csrf::token(),
        ]);
    }

    private function oldInput(): array
    {
        return (new OrderValidator([]))->normalize($_POST);
    }

    private function flash(string $type, string $text): void
    {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
