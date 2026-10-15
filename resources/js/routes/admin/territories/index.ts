import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import sourceCodes from './source-codes'
/**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\TerritoryController::index
 * @see app/Http/Controllers/Access/TerritoryController.php:21
 * @route '/admin/wilayah'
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
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:152
 * @route '/admin/wilayah'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/wilayah',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:152
 * @route '/admin/wilayah'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:152
 * @route '/admin/wilayah'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:152
 * @route '/admin/wilayah'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:152
 * @route '/admin/wilayah'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Access\TerritoryController::update
 * @see app/Http/Controllers/Access/TerritoryController.php:188
 * @route '/admin/wilayah/{territory}/ubah'
 */
export const update = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/wilayah/{territory}/ubah',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::update
 * @see app/Http/Controllers/Access/TerritoryController.php:188
 * @route '/admin/wilayah/{territory}/ubah'
 */
update.url = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { territory: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { territory: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    territory: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        territory: typeof args.territory === 'object'
                ? args.territory.id
                : args.territory,
                }

    return update.definition.url
            .replace('{territory}', parsedArgs.territory.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::update
 * @see app/Http/Controllers/Access/TerritoryController.php:188
 * @route '/admin/wilayah/{territory}/ubah'
 */
update.post = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::update
 * @see app/Http/Controllers/Access/TerritoryController.php:188
 * @route '/admin/wilayah/{territory}/ubah'
 */
    const updateForm = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::update
 * @see app/Http/Controllers/Access/TerritoryController.php:188
 * @route '/admin/wilayah/{territory}/ubah'
 */
        updateForm.post = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
export const options = (routeOptions?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: options.url(routeOptions),
    method: 'get',
})

options.definition = {
    methods: ["get","head"],
    url: '/admin/wilayah/pilihan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
options.url = (routeOptions?: RouteQueryOptions) => {
    return options.definition.url
 + queryParams(routeOptions)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
options.get = (routeOptions?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: options.url(routeOptions),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
options.head = (routeOptions?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: options.url(routeOptions),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
    const optionsForm = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: options.url(
            
                            routeOptions
                   ),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
        optionsForm.get = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: options.url(
                
                                routeOptions
                           ),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\TerritoryController::options
 * @see app/Http/Controllers/Access/TerritoryController.php:89
 * @route '/admin/wilayah/pilihan'
 */
        optionsForm.head = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: options.url({
                        [routeOptions?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(routeOptions?.query ?? routeOptions?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    options.form = optionsForm
/**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
export const show = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/wilayah/{territory}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
show.url = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { territory: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { territory: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    territory: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        territory: typeof args.territory === 'object'
                ? args.territory.id
                : args.territory,
                }

    return show.definition.url
            .replace('{territory}', parsedArgs.territory.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
show.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
show.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
    const showForm = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
        showForm.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\TerritoryController::show
 * @see app/Http/Controllers/Access/TerritoryController.php:69
 * @route '/admin/wilayah/{territory}'
 */
        showForm.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
export const children = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: children.url(args, options),
    method: 'get',
})

children.definition = {
    methods: ["get","head"],
    url: '/admin/wilayah/{territory}/anak',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
children.url = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { territory: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { territory: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    territory: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        territory: typeof args.territory === 'object'
                ? args.territory.id
                : args.territory,
                }

    return children.definition.url
            .replace('{territory}', parsedArgs.territory.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
children.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: children.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
children.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: children.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
    const childrenForm = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: children.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
        childrenForm.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: children.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\TerritoryController::children
 * @see app/Http/Controllers/Access/TerritoryController.php:107
 * @route '/admin/wilayah/{territory}/anak'
 */
        childrenForm.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: children.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    children.form = childrenForm
/**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
export const services = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: services.url(args, options),
    method: 'get',
})

services.definition = {
    methods: ["get","head"],
    url: '/admin/wilayah/{territory}/layanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
services.url = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { territory: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { territory: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    territory: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        territory: typeof args.territory === 'object'
                ? args.territory.id
                : args.territory,
                }

    return services.definition.url
            .replace('{territory}', parsedArgs.territory.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
services.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: services.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
services.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: services.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
    const servicesForm = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: services.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
        servicesForm.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: services.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\ServiceController::services
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
        servicesForm.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: services.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    services.form = servicesForm
const territories = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
update: Object.assign(update, update),
options: Object.assign(options, options),
show: Object.assign(show, show),
children: Object.assign(children, children),
services: Object.assign(services, services),
sourceCodes: Object.assign(sourceCodes, sourceCodes),
}

export default territories