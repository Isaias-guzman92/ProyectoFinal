package com.carrito_compras.core;

import org.springframework.stereotype.Component;
import org.springframework.ui.Model;

/**
 * En Spring Boot no necesitas una clase View para renderizar.
 * Thymeleaf se integra automáticamente.
 */
@Component
public class ViewHelper {

    /**
     * Agrega variables globales al modelo (equivalente a Twig globals)
     */
    public void addGlobalAttributes(Model model, String codUsr, Object flashMensajes) {
        model.addAttribute("cod_usr", codUsr);
        model.addAttribute("flash_mensajes", flashMensajes);
    }
}
