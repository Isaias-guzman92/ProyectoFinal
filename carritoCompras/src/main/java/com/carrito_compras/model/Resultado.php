package com.carrito_compras.model;

import com.fasterxml.jackson.annotation.JsonProperty;

public class Resultado {

    public static final String OK = "OK";
    public static final String NO = "NO";

    @JsonProperty("errno")
    private int errno;

    @JsonProperty("resultado")
    private String resultado;

    @JsonProperty("mensaje")
    private String mensaje;

    // Constructor
    public Resultado(int errno, String resultado, String mensaje) {
        this.errno = errno;
        this.resultado = resultado;
        this.mensaje = mensaje;
    }

    // Constructor vacío (opcional)
    public Resultado() {}

    // Getters y Setters
    public int getErrno() {
        return errno;
    }

    public void setErrno(int errno) {
        this.errno = errno;
    }

    public String getResultado() {
        return resultado;
    }

    public void setResultado(String resultado) {
        this.resultado = resultado;
    }

    public String getMensaje() {
        return mensaje;
    }

    public void setMensaje(String mensaje) {
        this.mensaje = mensaje;
    }

    // Método "fluent" opcional, similar a PHP __set
    public Resultado withErrno(int errno) {
        this.errno = errno;
        return this;
    }

    public Resultado withResultado(String resultado) {
        this.resultado = resultado;
        return this;
    }

    public Resultado withMensaje(String mensaje) {
        this.mensaje = mensaje;
        return this;
    }
}
