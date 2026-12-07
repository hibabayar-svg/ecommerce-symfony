<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class ShopController extends AbstractController
{
    #[Route('/shop', name: 'app_shop')]
    public function index(ProductRepository $repo): Response
    {
        return $this->render('shop/index.html.twig', [
            'c1' => $repo->findBy(['category' => 'c1']),
            'c2' => $repo->findBy(['category' => 'c2']),
            'c3' => $repo->findBy(['category' => 'c3']),
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add')]
    public function cartAdd(int $id, SessionInterface $session, Request $request): Response
    {
        $cart = $session->get('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $session->set('cart', $cart);

        // ✅ retourne à la page précédente
        return $this->redirect($request->headers->get('referer') ?? $this->generateUrl('app_home'));
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function cartRemove(int $id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        unset($cart[$id]);
        $session->set('cart', $cart);
        return $this->redirectToRoute('cart_show');
    }

    #[Route('/cart', name: 'cart_show')]
    public function cartShow(SessionInterface $session, ProductRepository $repo): Response
    {
        $cart  = $session->get('cart', []);
        $items = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $product = $repo->find($id);
            if ($product) {
                $items[] = ['product' => $product, 'qty' => $qty];
                $total  += $product->getPrice() * $qty;
            }
        }
        return $this->render('shop/cart.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/wishlist/add/{id}', name: 'wishlist_add')]
    public function wishlistAdd(int $id, SessionInterface $session, Request $request): Response
    {
        $wish = $session->get('wishlist', []);
        if (!in_array($id, $wish)) {
            $wish[] = $id;
        }
        $session->set('wishlist', $wish);

        // ✅ retourne à la page précédente
        return $this->redirect($request->headers->get('referer') ?? $this->generateUrl('app_home'));
    }

    #[Route('/wishlist/remove/{id}', name: 'wishlist_remove')]
    public function wishlistRemove(int $id, SessionInterface $session): Response
    {
        $wish = $session->get('wishlist', []);
        $wish = array_filter($wish, fn($i) => $i !== $id);
        $session->set('wishlist', array_values($wish));
        return $this->redirectToRoute('wishlist_show');
    }

    #[Route('/wishlist', name: 'wishlist_show')]
    public function wishlistShow(SessionInterface $session, ProductRepository $repo): Response
    {
        $wish  = $session->get('wishlist', []);
        $items = array_filter(array_map(fn($id) => $repo->find($id), $wish));
        return $this->render('shop/wishlist.html.twig', ['items' => $items]);
    }

    #[Route('/wishlist/to-cart/{id}', name: 'wishlist_to_cart')]
    public function wishlistToCart(int $id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $session->set('cart', $cart);

        $wish = $session->get('wishlist', []);
        $wish = array_filter($wish, fn($i) => $i !== $id);
        $session->set('wishlist', array_values($wish));

        return $this->redirectToRoute('cart_show');
    }
}