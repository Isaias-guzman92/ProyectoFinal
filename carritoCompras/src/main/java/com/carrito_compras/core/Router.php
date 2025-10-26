package com.carrito_compras.controller;

import com.carrito_compras.model.Producto;
import com.carrito_compras.service.ProductoService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;

import java.util.List;

@Controller
public class HomeController {

    @Autowired
    private ProductoService productoService;

    // Equivalente a indexAction en PHP
    @GetMapping("/")
    public String index(Model model) {
        List<Producto> productos = productoService.getAllProductos();
        model.addAttribute("productos", productos);
        return "Home/index"; // Thymeleaf template: src/main/resources/templates/Home/index.html
    }
}
