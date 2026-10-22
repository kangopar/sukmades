import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/konfigurasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::index
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:31
 * @route '/admin/konfigurasi'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/admin/konfigurasi/baru',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
    const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: create.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
        createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::create
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:135
 * @route '/admin/konfigurasi/baru'
 */
        createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    create.form = createForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::store
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:152
 * @route '/admin/konfigurasi'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::store
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:152
 * @route '/admin/konfigurasi'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::store
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:152
 * @route '/admin/konfigurasi'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::store
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:152
 * @route '/admin/konfigurasi'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::store
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:152
 * @route '/admin/konfigurasi'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
export const show = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/konfigurasi/{configuration}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
show.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return show.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
show.get = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
show.head = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
    const showForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
        showForm.get = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::show
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:143
 * @route '/admin/konfigurasi/{configuration}'
 */
        showForm.head = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
export const qr = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: qr.url(args, options),
    method: 'get',
})

qr.definition = {
    methods: ["get","head"],
    url: '/admin/konfigurasi/{configuration}/qr',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
qr.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return qr.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
qr.get = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: qr.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
qr.head = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: qr.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
    const qrForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: qr.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
        qrForm.get = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: qr.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::qr
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:173
 * @route '/admin/konfigurasi/{configuration}/qr'
 */
        qrForm.head = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: qr.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    qr.form = qrForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::destroy
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:188
 * @route '/admin/konfigurasi/{configuration}'
 */
export const destroy = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/konfigurasi/{configuration}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::destroy
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:188
 * @route '/admin/konfigurasi/{configuration}'
 */
destroy.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return destroy.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::destroy
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:188
 * @route '/admin/konfigurasi/{configuration}'
 */
destroy.delete = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::destroy
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:188
 * @route '/admin/konfigurasi/{configuration}'
 */
    const destroyForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::destroy
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:188
 * @route '/admin/konfigurasi/{configuration}'
 */
        destroyForm.delete = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::update
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:162
 * @route '/admin/konfigurasi/{configuration}'
 */
export const update = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/admin/konfigurasi/{configuration}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::update
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:162
 * @route '/admin/konfigurasi/{configuration}'
 */
update.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return update.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::update
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:162
 * @route '/admin/konfigurasi/{configuration}'
 */
update.put = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::update
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:162
 * @route '/admin/konfigurasi/{configuration}'
 */
    const updateForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::update
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:162
 * @route '/admin/konfigurasi/{configuration}'
 */
        updateForm.put = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::submit
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:199
 * @route '/admin/konfigurasi/{configuration}/ajukan'
 */
export const submit = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

submit.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi/{configuration}/ajukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::submit
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:199
 * @route '/admin/konfigurasi/{configuration}/ajukan'
 */
submit.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return submit.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::submit
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:199
 * @route '/admin/konfigurasi/{configuration}/ajukan'
 */
submit.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::submit
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:199
 * @route '/admin/konfigurasi/{configuration}/ajukan'
 */
    const submitForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::submit
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:199
 * @route '/admin/konfigurasi/{configuration}/ajukan'
 */
        submitForm.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit.url(args, options),
            method: 'post',
        })
    
    submit.form = submitForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::review
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:207
 * @route '/admin/konfigurasi/{configuration}/tinjau'
 */
export const review = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

review.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi/{configuration}/tinjau',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::review
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:207
 * @route '/admin/konfigurasi/{configuration}/tinjau'
 */
review.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return review.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::review
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:207
 * @route '/admin/konfigurasi/{configuration}/tinjau'
 */
review.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::review
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:207
 * @route '/admin/konfigurasi/{configuration}/tinjau'
 */
    const reviewForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: review.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::review
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:207
 * @route '/admin/konfigurasi/{configuration}/tinjau'
 */
        reviewForm.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: review.url(args, options),
            method: 'post',
        })
    
    review.form = reviewForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publish
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:219
 * @route '/admin/konfigurasi/{configuration}/terbit'
 */
export const publish = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

publish.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi/{configuration}/terbit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publish
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:219
 * @route '/admin/konfigurasi/{configuration}/terbit'
 */
publish.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return publish.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publish
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:219
 * @route '/admin/konfigurasi/{configuration}/terbit'
 */
publish.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publish
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:219
 * @route '/admin/konfigurasi/{configuration}/terbit'
 */
    const publishForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publish.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publish
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:219
 * @route '/admin/konfigurasi/{configuration}/terbit'
 */
        publishForm.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publish.url(args, options),
            method: 'post',
        })
    
    publish.form = publishForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::pause
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:227
 * @route '/admin/konfigurasi/{configuration}/jeda'
 */
export const pause = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pause.url(args, options),
    method: 'post',
})

pause.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi/{configuration}/jeda',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::pause
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:227
 * @route '/admin/konfigurasi/{configuration}/jeda'
 */
pause.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return pause.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::pause
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:227
 * @route '/admin/konfigurasi/{configuration}/jeda'
 */
pause.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pause.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::pause
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:227
 * @route '/admin/konfigurasi/{configuration}/jeda'
 */
    const pauseForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: pause.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::pause
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:227
 * @route '/admin/konfigurasi/{configuration}/jeda'
 */
        pauseForm.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: pause.url(args, options),
            method: 'post',
        })
    
    pause.form = pauseForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::resume
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:250
 * @route '/admin/konfigurasi/{configuration}/lanjut'
 */
export const resume = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resume.url(args, options),
    method: 'post',
})

resume.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi/{configuration}/lanjut',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::resume
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:250
 * @route '/admin/konfigurasi/{configuration}/lanjut'
 */
resume.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return resume.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::resume
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:250
 * @route '/admin/konfigurasi/{configuration}/lanjut'
 */
resume.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resume.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::resume
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:250
 * @route '/admin/konfigurasi/{configuration}/lanjut'
 */
    const resumeForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resume.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::resume
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:250
 * @route '/admin/konfigurasi/{configuration}/lanjut'
 */
        resumeForm.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resume.url(args, options),
            method: 'post',
        })
    
    resume.form = resumeForm
/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publishResults
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:266
 * @route '/admin/konfigurasi/{configuration}/terbit-hasil'
 */
export const publishResults = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publishResults.url(args, options),
    method: 'post',
})

publishResults.definition = {
    methods: ["post"],
    url: '/admin/konfigurasi/{configuration}/terbit-hasil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publishResults
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:266
 * @route '/admin/konfigurasi/{configuration}/terbit-hasil'
 */
publishResults.url = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { configuration: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { configuration: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    configuration: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        configuration: typeof args.configuration === 'object'
                ? args.configuration.id
                : args.configuration,
                }

    return publishResults.definition.url
            .replace('{configuration}', parsedArgs.configuration.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publishResults
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:266
 * @route '/admin/konfigurasi/{configuration}/terbit-hasil'
 */
publishResults.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publishResults.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publishResults
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:266
 * @route '/admin/konfigurasi/{configuration}/terbit-hasil'
 */
    const publishResultsForm = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publishResults.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\SurveyConfigurationController::publishResults
 * @see app/Http/Controllers/Master/SurveyConfigurationController.php:266
 * @route '/admin/konfigurasi/{configuration}/terbit-hasil'
 */
        publishResultsForm.post = (args: { configuration: number | { id: number } } | [configuration: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publishResults.url(args, options),
            method: 'post',
        })
    
    publishResults.form = publishResultsForm
const configurations = {
    index: Object.assign(index, index),
create: Object.assign(create, create),
store: Object.assign(store, store),
show: Object.assign(show, show),
qr: Object.assign(qr, qr),
destroy: Object.assign(destroy, destroy),
update: Object.assign(update, update),
submit: Object.assign(submit, submit),
review: Object.assign(review, review),
publish: Object.assign(publish, publish),
pause: Object.assign(pause, pause),
resume: Object.assign(resume, resume),
publishResults: Object.assign(publishResults, publishResults),
}

export default configurations