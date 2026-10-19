import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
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
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
export const show = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/direktori/{district}/{unit}/{service}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
show.url = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{district}', parsedArgs.district.toString())
            .replace('{unit}', parsedArgs.unit.toString())
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
show.get = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
show.head = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
    const showForm = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
        showForm.get = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicDirectoryController::show
 * @see app/Http/Controllers/Public/PublicDirectoryController.php:50
 * @route '/direktori/{district}/{unit}/{service}'
 */
        showForm.head = (args: { district: string | number, unit: string | number, service: string | number } | [district: string | number, unit: string | number, service: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const service = {
    file: Object.assign(file, file),
show: Object.assign(show, show),
}

export default service