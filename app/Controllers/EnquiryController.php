<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Core\Session;
use App\Models\Product;
use App\Services\EnquiryBasket;
use App\Services\EnquiryService;

/** Enquiry list ("basket"), the customisation request form and the contact form. */
final class EnquiryController extends Controller
{
    public function basket(): void
    {
        $this->view('pages/basket', [
            'title'        => 'Your enquiry',
            'lines'        => EnquiryBasket::lines(),
            'projectTypes' => EnquiryService::PROJECT_TYPES,
        ]);
    }

    public function add(): void
    {
        $product = Product::findManyActive([$this->postInt('product_id')]);
        if (!$product) {
            Response::redirect('collections');
        }
        $product = reset($product);
        EnquiryBasket::add((int) $product['id'], max((int) $product['min_quantity'], $this->postInt('quantity', 1)));
        Session::flash('success', '“' . $product['name'] . '” was added to your enquiry.');
        Response::back('enquiry');
    }

    public function update(): void
    {
        $this->applyQuantities();
        Session::flash('success', 'Quantities updated.');
        Response::redirect('enquiry');
    }

    public function remove(): void
    {
        EnquiryBasket::set($this->postInt('product_id'), 0);
        Response::redirect('enquiry');
    }

    public function submit(): void
    {
        $this->applyQuantities();
        $lines = EnquiryBasket::lines();
        if (!$lines) {
            Session::flash('error', 'Your enquiry list is empty.');
            Response::redirect('enquiry');
        }

        $items = array_map(static fn (array $line): array => [
            'product_id'   => (int) $line['product']['id'],
            'product_name' => $line['product']['name'],
            'sku'          => $line['product']['sku'],
            'quantity'     => $line['quantity'],
        ], $lines);

        EnquiryService::submit('order', $items);
        EnquiryBasket::clear();
        Response::redirect('enquiry/thank-you');
    }

    public function thankYou(): void
    {
        $this->view('pages/thank-you', ['title' => 'Thank you']);
    }

    public function customizeForm(): void
    {
        $slug = $this->queryString('product');
        $product = $slug !== '' ? Product::findBySlug($slug) : null;

        $this->view('pages/customize', [
            'title'        => 'Customise your product',
            'description'  => 'Tell us what you need — sizes, finishes, branding and quantities — and our team will design and source it for your property.',
            'product'      => $product,
            'projectTypes' => EnquiryService::PROJECT_TYPES,
        ]);
    }

    public function customize(): void
    {
        $items = [];
        $product = Product::findManyActive([$this->postInt('product_id')]);
        if ($product) {
            $product = reset($product);
            $items[] = [
                'product_id'   => (int) $product['id'],
                'product_name' => $product['name'],
                'sku'          => $product['sku'],
                'quantity'     => max(1, min(EnquiryBasket::MAX_QTY, $this->postInt('quantity', 1))),
            ];
        }
        EnquiryService::submit('custom', $items, true);
        Response::redirect('enquiry/thank-you');
    }

    public function contact(): void
    {
        EnquiryService::submit('contact', [], true);
        Response::redirect('enquiry/thank-you');
    }

    /** Save the quantity[productId] inputs posted from the enquiry page. */
    private function applyQuantities(): void
    {
        $quantities = $_POST['quantity'] ?? [];
        if (!is_array($quantities)) {
            return;
        }
        $basket = EnquiryBasket::raw();
        foreach ($quantities as $id => $qty) {
            if (is_int($id) && isset($basket[$id]) && is_string($qty) && ctype_digit($qty)) {
                EnquiryBasket::set($id, (int) $qty);
            }
        }
    }
}
