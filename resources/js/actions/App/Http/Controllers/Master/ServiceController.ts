import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
export const forTerritory = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: forTerritory.url(args, options),
    method: 'get',
})

forTerritory.definition = {
    methods: ["get","head"],
    url: '/admin/wilayah/{territory}/layanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
forTerritory.url = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return forTerritory.definition.url
            .replace('{territory}', parsedArgs.territory.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
forTerritory.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: forTerritory.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
forTerritory.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: forTerritory.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
    const forTerritoryForm = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: forTerritory.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
        forTerritoryForm.get = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: forTerritory.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\ServiceController::forTerritory
 * @see app/Http/Controllers/Master/ServiceController.php:276
 * @route '/admin/wilayah/{territory}/layanan'
 */
        forTerritoryForm.head = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: forTerritory.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    forTerritory.form = forTerritoryForm
/**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/layanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\ServiceController::index
 * @see app/Http/Controllers/Master/ServiceController.php:27
 * @route '/admin/layanan'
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
* @see \App\Http\Controllers\Master\ServiceController::store
 * @see app/Http/Controllers/Master/ServiceController.php:116
 * @route '/admin/layanan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/layanan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::store
 * @see app/Http/Controllers/Master/ServiceController.php:116
 * @route '/admin/layanan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::store
 * @see app/Http/Controllers/Master/ServiceController.php:116
 * @route '/admin/layanan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::store
 * @see app/Http/Controllers/Master/ServiceController.php:116
 * @route '/admin/layanan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::store
 * @see app/Http/Controllers/Master/ServiceController.php:116
 * @route '/admin/layanan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\ServiceController::archive
 * @see app/Http/Controllers/Master/ServiceController.php:248
 * @route '/admin/layanan/arsip'
 */
export const archive = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archive.url(options),
    method: 'post',
})

archive.definition = {
    methods: ["post"],
    url: '/admin/layanan/arsip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::archive
 * @see app/Http/Controllers/Master/ServiceController.php:248
 * @route '/admin/layanan/arsip'
 */
archive.url = (options?: RouteQueryOptions) => {
    return archive.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::archive
 * @see app/Http/Controllers/Master/ServiceController.php:248
 * @route '/admin/layanan/arsip'
 */
archive.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archive.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::archive
 * @see app/Http/Controllers/Master/ServiceController.php:248
 * @route '/admin/layanan/arsip'
 */
    const archiveForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: archive.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::archive
 * @see app/Http/Controllers/Master/ServiceController.php:248
 * @route '/admin/layanan/arsip'
 */
        archiveForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: archive.url(options),
            method: 'post',
        })
    
    archive.form = archiveForm
/**
* @see \App\Http\Controllers\Master\ServiceController::status
 * @see app/Http/Controllers/Master/ServiceController.php:198
 * @route '/admin/layanan/{service}/status'
 */
export const status = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

status.definition = {
    methods: ["post"],
    url: '/admin/layanan/{service}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::status
 * @see app/Http/Controllers/Master/ServiceController.php:198
 * @route '/admin/layanan/{service}/status'
 */
status.url = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { service: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { service: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    service: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        service: typeof args.service === 'object'
                ? args.service.id
                : args.service,
                }

    return status.definition.url
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::status
 * @see app/Http/Controllers/Master/ServiceController.php:198
 * @route '/admin/layanan/{service}/status'
 */
status.post = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::status
 * @see app/Http/Controllers/Master/ServiceController.php:198
 * @route '/admin/layanan/{service}/status'
 */
    const statusForm = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: status.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::status
 * @see app/Http/Controllers/Master/ServiceController.php:198
 * @route '/admin/layanan/{service}/status'
 */
        statusForm.post = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: status.url(args, options),
            method: 'post',
        })
    
    status.form = statusForm
/**
* @see \App\Http\Controllers\Master\ServiceController::details
 * @see app/Http/Controllers/Master/ServiceController.php:181
 * @route '/admin/layanan/{service}/kelengkapan'
 */
export const details = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: details.url(args, options),
    method: 'post',
})

details.definition = {
    methods: ["post"],
    url: '/admin/layanan/{service}/kelengkapan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::details
 * @see app/Http/Controllers/Master/ServiceController.php:181
 * @route '/admin/layanan/{service}/kelengkapan'
 */
details.url = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { service: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { service: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    service: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        service: typeof args.service === 'object'
                ? args.service.id
                : args.service,
                }

    return details.definition.url
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::details
 * @see app/Http/Controllers/Master/ServiceController.php:181
 * @route '/admin/layanan/{service}/kelengkapan'
 */
details.post = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: details.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::details
 * @see app/Http/Controllers/Master/ServiceController.php:181
 * @route '/admin/layanan/{service}/kelengkapan'
 */
    const detailsForm = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: details.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::details
 * @see app/Http/Controllers/Master/ServiceController.php:181
 * @route '/admin/layanan/{service}/kelengkapan'
 */
        detailsForm.post = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: details.url(args, options),
            method: 'post',
        })
    
    details.form = detailsForm
/**
* @see \App\Http\Controllers\Master\ServiceController::update
 * @see app/Http/Controllers/Master/ServiceController.php:151
 * @route '/admin/layanan/{service}'
 */
export const update = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/layanan/{service}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::update
 * @see app/Http/Controllers/Master/ServiceController.php:151
 * @route '/admin/layanan/{service}'
 */
update.url = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { service: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { service: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    service: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        service: typeof args.service === 'object'
                ? args.service.id
                : args.service,
                }

    return update.definition.url
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::update
 * @see app/Http/Controllers/Master/ServiceController.php:151
 * @route '/admin/layanan/{service}'
 */
update.post = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::update
 * @see app/Http/Controllers/Master/ServiceController.php:151
 * @route '/admin/layanan/{service}'
 */
    const updateForm = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::update
 * @see app/Http/Controllers/Master/ServiceController.php:151
 * @route '/admin/layanan/{service}'
 */
        updateForm.post = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
export const download = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/admin/layanan/{service}/berkas/{kind}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
download.url = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    service: args[0],
                    kind: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        service: typeof args.service === 'object'
                ? args.service.id
                : args.service,
                                kind: args.kind,
                }

    return download.definition.url
            .replace('{service}', parsedArgs.service.toString())
            .replace('{kind}', parsedArgs.kind.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
download.get = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
download.head = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
    const downloadForm = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
        downloadForm.get = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\ServiceController::download
 * @see app/Http/Controllers/Master/ServiceController.php:221
 * @route '/admin/layanan/{service}/berkas/{kind}'
 */
        downloadForm.head = (args: { service: number | { id: number }, kind: string | number } | [service: number | { id: number }, kind: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    download.form = downloadForm
const ServiceController = { forTerritory, index, store, archive, status, details, update, download }

export default ServiceController