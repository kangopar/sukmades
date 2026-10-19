import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/direktori',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::index
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:17
 * @route '/direktori'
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
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
export const legacyService = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: legacyService.url(args, options),
    method: 'get',
})

legacyService.definition = {
    methods: ["get","head"],
    url: '/direktori/layanan/{code}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
legacyService.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return legacyService.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
legacyService.get = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: legacyService.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
legacyService.head = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: legacyService.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
    const legacyServiceForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: legacyService.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
        legacyServiceForm.get = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: legacyService.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::legacyService
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
        legacyServiceForm.head = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: legacyService.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    legacyService.form = legacyServiceForm
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
export const file = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: file.url(args, options),
    method: 'get',
})

file.definition = {
    methods: ["get","head"],
    url: '/direktori/{district}/{unit}/{service}/berkas/{kind}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
file.url = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    district: args[0],
                    unit: args[1],
                    service: args[2],
                    kind: args[3],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        district: args.district,
                                unit: args.unit,
                                service: args.service,
                                kind: args.kind,
                }

    return file.definition.url
            .replace('{district}', parsedArgs.district.toString())
            .replace('{unit}', parsedArgs.unit.toString())
            .replace('{service}', parsedArgs.service.toString())
            .replace('{kind}', parsedArgs.kind.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
file.get = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: file.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
file.head = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: file.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
    const fileForm = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: file.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
        fileForm.get = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: file.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::file
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:61
 * @route '/direktori/{district}/{unit}/{service}/berkas/{kind}'
 */
        fileForm.head = (args: { district: string | number, unit: string | number, service: string | number, kind: string | number } | [district: string | number, unit: string | number, service: string | number, kind: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: file.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    file.form = fileForm
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
export const service = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: service.url(args, options),
    method: 'get',
})

service.definition = {
    methods: ["get","head"],
    url: '/direktori/{district}/{unit}/{service}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
service.url = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    district: args[0],
                    unit: args[1],
                    service: args[2],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        district: args.district,
                                unit: args.unit,
                                service: args.service,
                }

    return service.definition.url
            .replace('{district}', parsedArgs.district.toString())
            .replace('{unit}', parsedArgs.unit.toString())
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
service.get = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: service.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
service.head = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: service.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
    const serviceForm = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: service.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
        serviceForm.get = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: service.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
        serviceForm.head = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: service.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    service.form = serviceForm
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
export const unit = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unit.url(args, options),
    method: 'get',
})

unit.definition = {
    methods: ["get","head"],
    url: '/direktori/{district}/{unit}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
unit.url = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    district: args[0],
                    unit: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        district: args.district,
                                unit: args.unit,
                }

    return unit.definition.url
            .replace('{district}', parsedArgs.district.toString())
            .replace('{unit}', parsedArgs.unit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
unit.get = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
unit.head = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: unit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
    const unitForm = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: unit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
        unitForm.get = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: unit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::unit
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:35
 * @route '/direktori/{district}/{unit}'
 */
        unitForm.head = (args: { district: string | number, unit: string | number } | [district: string | number, unit: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: unit.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    unit.form = unitForm
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
export const show = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/direktori/{code}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
show.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return show.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
show.get = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
show.head = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
    const showForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
        showForm.get = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:24
 * @route '/direktori/{code}'
 */
        showForm.head = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const PublicDirectoryController = { index, legacyService, file, service, unit, show }

export default PublicDirectoryController