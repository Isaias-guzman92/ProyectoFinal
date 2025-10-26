package com.carrito_compras.model;

import jakarta.persistence.*;
import java.util.List;

@Entity
@Table(name = "shopping_cart")
public class ShoppingCart {

    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long idShoppingCart;

    private String codUsuario;

    private Long idProducto;

    private int cantidad;

    // Constructor vacío
    public ShoppingCart() {}

    // Constructor completo
    public ShoppingCart(String codUsuario, Long idProducto, int cantidad) {
        this.codUsuario = codUsuario;
        this.idProducto = idProducto;
        this.cantidad = cantidad;
    }

    // Getters y Setters
    public Long getIdShoppingCart() { return idShoppingCart; }
    public void setIdShoppingCart(Long idShoppingCart) { this.idShoppingCart = idShoppingCart; }

    public String getCodUsuario() { return codUsuario; }
    public void setCodUsuario(String codUsuario) { this.codUsuario = codUsuario; }

    public Long getIdProducto() { return idProducto; }
    public void setIdProducto(Long idProducto) { this.idProducto = idProducto; }

    public int getCantidad() { return cantidad; }
    public void setCantidad(int cantidad) { this.cantidad = cantidad; }
}
