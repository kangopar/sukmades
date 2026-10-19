import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import service6abfdd from './service'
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
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
export const service = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: service.url(args, options),
    method: 'get',
})

service.definition = {
    methods: ["get","head"],
    url: '/direktori/layanan/{code}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
service.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return service.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
service.get = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: service.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
service.head = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: service.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
    const serviceForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: service.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
        serviceForm.get = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: service.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::service
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:88
 * @route '/direktori/layanan/{code}'
 */
        serviceForm.head = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
const directory = {
    index: Object.assign(index, index),
service: Object.assign(service, service6abfdd),
unit: Object.assign(unit, unit),
show: Object.assign(show, show),
}

export default directory