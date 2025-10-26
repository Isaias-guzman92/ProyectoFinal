package com.carrito_compras.core;

import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.ControllerAdvice;
import org.springframework.web.bind.annotation.ExceptionHandler;
import org.springframework.http.HttpStatus;
import org.springframework.web.bind.annotation.ResponseStatus;
import org.springframework.web.servlet.ModelAndView;

import java.io.PrintWriter;
import java.io.StringWriter;
import java.time.LocalDate;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;

/**
 * Global exception handler
 */
@ControllerAdvice
public class GlobalExceptionHandler {

    // Cambiar a true si quieres mostrar errores detallados en pantalla
    private static final boolean SHOW_ERRORS = true;

    @ExceptionHandler(Exception.class)
    @ResponseStatus(HttpStatus.INTERNAL_SERVER_ERROR)
    public ModelAndView handleException(Exception ex) {
        if (SHOW_ERRORS) {
            // Mostrar detalles del error en pantalla
            ModelAndView model = new ModelAndView("error/detail");
            model.addObject("exceptionClass", ex.getClass().getName());
            model.addObject("message", ex.getMessage());

            StringWriter sw = new StringWriter();
            ex.printStackTrace(new PrintWriter(sw));
            model.addObject("stackTrace", sw.toString());

            return model;
        } else {
            // Guardar en log
            try {
                String logDir = "logs";
                Files.createDirectories(Paths.get(logDir));
                Path logFile = Paths.get(logDir, LocalDate.now() + ".txt");
                StringWriter sw = new StringWriter();
                ex.printStackTrace(new PrintWriter(sw));
                String logMessage = "Uncaught exception: " + ex.getClass().getName() +
                        " with message: " + ex.getMessage() + "\n" +
                        sw.toString();
                Files.writeString(logFile, logMessage + "\n", java.nio.file.StandardOpenOption.CREATE, java.nio.file.StandardOpenOption.APPEND);
            } catch (Exception e) {
                e.printStackTrace();
            }

            // Retornar página de error genérica
            return new ModelAndView("error/500");
        }
    }
}
