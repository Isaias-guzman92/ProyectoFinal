package com.carrito_compras.core;

import org.springframework.stereotype.Component;
import org.springframework.web.servlet.mvc.support.RedirectAttributes;

/**
 * Base controller
 *
 * Esta clase puede ser extendida por todos los controladores
 * para agregar métodos comunes como redirección o filtros antes/después.
 */
@Component
public abstract class BaseController {

    /**
     * Método ejecutado antes de cualquier acción.
     * Puede ser sobrescrito en los controladores hijos.
     */
    protected void before() {
        // Código que quieras ejecutar antes de cada método
    }

    /**
     * Método ejecutado después de cualquier acción.
     * Puede ser sobrescrito en los controladores hijos.
     */
    protected void after() {
        // Código que quieras ejecutar después de cada método
    }

    /**
     * Redirige a otra URL con código 303
     *
     * @param url Ruta a redirigir
     * @param redirectAttributes Para enviar mensajes flash si es necesario
     * @return String con "redirect:/..."
     */
    protected String redirect(String url, RedirectAttributes redirectAttributes) {
        // Se puede agregar lógica de mensajes flash
        return "redirect:" + url;
    }

    /**
     * Sobrecarga simple de redirect sin flash
     */
    protected String redirect(String url) {
        return "redirect:" + url;
    }
}
