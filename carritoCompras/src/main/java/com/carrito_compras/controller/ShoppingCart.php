package com.carrito_compras.controller;

import com.carrito_compras.model.Producto;
import com.carrito_compras.service.ProductoService;
import com.carrito_compras.service.ShoppingCartService;
import com.carrito_compras.util.FlashMessageService;
import com.carrito_compras.util.AuthService;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@Controller
@RequestMapping("/cart")
public class ShoppingCartController {

    private final ShoppingCartService shoppingCartService;
    private final ProductoService productoService;
    private final AuthService authService;
    private final FlashMessageService flashService;

    public ShoppingCartController(ShoppingCartService shoppingCartService,
                                  ProductoService productoService,
                                  AuthService authService,
                                  FlashMessageService flashService) {
        this.shoppingCartService = shoppingCartService;
        this.productoService = productoService;
        this.authService = authService;
        this.flashService = flashService;
    }

    /**
     * Muestra la página principal del carrito de compras
     */
    @GetMapping
    public String index(Model model) {
        String usuario = authService.getUsuarioActual();
        List<Producto> productos = shoppingCartService.getAll(usuario);
        model.addAttribute("productos", productos);
        return "ShoppingCart/index";
    }

    /**
     * Agrega un elemento al carrito de compras
     */
    @PostMapping("/agregar/{token}")
    public String agregar(@PathVariable("token") String token,
                          @ModelAttribute Producto producto,
                          Model model) {
        if (producto == null) {
            // Si no hay producto, se muestra la lista de productos
            model.addAttribute("productos", productoService.listarProductos());
            return "Home/index";
        }

        shoppingCartService.agregar(token, producto);
        flashService.agregarMensaje("Producto agregado", FlashMessageService.Tipo.EXITO, 2);

        return "redirect:/cart";
    }

    /**
     * Elimina un elemento del carrito de compras
     */
    @PostMapping("/eliminar/{id}")
    public String eliminar(@PathVariable("id") Long id, Model model) {
        shoppingCartService.eliminar(id);
        String usuario = authService.getUsuarioActual();
        model.addAttribute("productos", shoppingCartService.getAll(usuario));
        return "ShoppingCart/index";
    }

    /**
     * Vacía completamente el carrito de compras
     */
    @PostMapping("/vaciar/{token}")
    public String vaciar(@PathVariable("token") String token, Model model) {
        shoppingCartService.eliminarTodos(token);
        String usuario = authService.getUsuarioActual();
        model.addAttribute("productos", shoppingCartService.getAll(usuario));
        return "ShoppingCart/index";
    }
}
