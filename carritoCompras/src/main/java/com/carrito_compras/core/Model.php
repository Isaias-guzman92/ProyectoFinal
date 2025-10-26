package com.carrito_compras.core;

import org.springframework.beans.factory.annotation.Autowired;
import javax.persistence.EntityManager;
import javax.persistence.PersistenceContext;
import javax.transaction.Transactional;
import java.util.List;

/**
 * Base model
 *
 * Proporciona métodos comunes para manejar entidades con JPA
 */
@Transactional
public abstract class BaseModel<T> {

    @PersistenceContext
    protected EntityManager entityManager;

    /**
     * Guardar o actualizar una entidad
     */
    public T save(T entity) {
        return entityManager.merge(entity);
    }

    /**
     * Buscar todas las entidades de la tabla correspondiente
     */
    public List<T> findAll(Class<T> clazz) {
        return entityManager.createQuery("FROM " + clazz.getSimpleName(), clazz)
                .getResultList();
    }

    /**
     * Buscar entidades por campo y valor (similar a SELECT WHERE)
     */
    public List<T> findWhere(Class<T> clazz, String fieldName, Object value) {
        String qlString = "FROM " + clazz.getSimpleName() + " e WHERE e." + fieldName + " = :value";
        return entityManager.createQuery(qlString, clazz)
                .setParameter("value", value)
                .getResultList();
    }
}
