import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/standar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\StandardController::index
 * @see app/Http/Controllers/Master/StandardController.php:25
 * @route '/admin/standar'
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
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
export const show = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/standar/{service}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
show.url = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
show.get = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
show.head = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
    const showForm = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
        showForm.get = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\StandardController::show
 * @see app/Http/Controllers/Master/StandardController.php:86
 * @route '/admin/standar/{service}'
 */
        showForm.head = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Master\StandardController::save
 * @see app/Http/Controllers/Master/StandardController.php:123
 * @route '/admin/standar/{service}'
 */
export const save = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: save.url(args, options),
    method: 'put',
})

save.definition = {
    methods: ["put"],
    url: '/admin/standar/{service}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Master\StandardController::save
 * @see app/Http/Controllers/Master/StandardController.php:123
 * @route '/admin/standar/{service}'
 */
save.url = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return save.definition.url
            .replace('{service}', parsedArgs.service.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::save
 * @see app/Http/Controllers/Master/StandardController.php:123
 * @route '/admin/standar/{service}'
 */
save.put = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: save.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::save
 * @see app/Http/Controllers/Master/StandardController.php:123
 * @route '/admin/standar/{service}'
 */
    const saveForm = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: save.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::save
 * @see app/Http/Controllers/Master/StandardController.php:123
 * @route '/admin/standar/{service}'
 */
        saveForm.put = (args: { service: number | { id: number } } | [service: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: save.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    save.form = saveForm
/**
* @see \App\Http\Controllers\Master\StandardController::revise
 * @see app/Http/Controllers/Master/StandardController.php:168
 * @route '/admin/revisi-standar/{revision}/buka'
 */
export const revise = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revise.url(args, options),
    method: 'post',
})

revise.definition = {
    methods: ["post"],
    url: '/admin/revisi-standar/{revision}/buka',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\StandardController::revise
 * @see app/Http/Controllers/Master/StandardController.php:168
 * @route '/admin/revisi-standar/{revision}/buka'
 */
revise.url = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { revision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { revision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    revision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        revision: typeof args.revision === 'object'
                ? args.revision.id
                : args.revision,
                }

    return revise.definition.url
            .replace('{revision}', parsedArgs.revision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::revise
 * @see app/Http/Controllers/Master/StandardController.php:168
 * @route '/admin/revisi-standar/{revision}/buka'
 */
revise.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revise.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::revise
 * @see app/Http/Controllers/Master/StandardController.php:168
 * @route '/admin/revisi-standar/{revision}/buka'
 */
    const reviseForm = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: revise.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::revise
 * @see app/Http/Controllers/Master/StandardController.php:168
 * @route '/admin/revisi-standar/{revision}/buka'
 */
        reviseForm.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: revise.url(args, options),
            method: 'post',
        })
    
    revise.form = reviseForm
/**
* @see \App\Http\Controllers\Master\StandardController::submit
 * @see app/Http/Controllers/Master/StandardController.php:176
 * @route '/admin/revisi-standar/{revision}/ajukan'
 */
export const submit = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

submit.definition = {
    methods: ["post"],
    url: '/admin/revisi-standar/{revision}/ajukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\StandardController::submit
 * @see app/Http/Controllers/Master/StandardController.php:176
 * @route '/admin/revisi-standar/{revision}/ajukan'
 */
submit.url = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { revision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { revision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    revision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        revision: typeof args.revision === 'object'
                ? args.revision.id
                : args.revision,
                }

    return submit.definition.url
            .replace('{revision}', parsedArgs.revision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::submit
 * @see app/Http/Controllers/Master/StandardController.php:176
 * @route '/admin/revisi-standar/{revision}/ajukan'
 */
submit.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::submit
 * @see app/Http/Controllers/Master/StandardController.php:176
 * @route '/admin/revisi-standar/{revision}/ajukan'
 */
    const submitForm = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::submit
 * @see app/Http/Controllers/Master/StandardController.php:176
 * @route '/admin/revisi-standar/{revision}/ajukan'
 */
        submitForm.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit.url(args, options),
            method: 'post',
        })
    
    submit.form = submitForm
/**
* @see \App\Http\Controllers\Master\StandardController::review
 * @see app/Http/Controllers/Master/StandardController.php:184
 * @route '/admin/revisi-standar/{revision}/tinjau'
 */
export const review = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

review.definition = {
    methods: ["post"],
    url: '/admin/revisi-standar/{revision}/tinjau',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\StandardController::review
 * @see app/Http/Controllers/Master/StandardController.php:184
 * @route '/admin/revisi-standar/{revision}/tinjau'
 */
review.url = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { revision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { revision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    revision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        revision: typeof args.revision === 'object'
                ? args.revision.id
                : args.revision,
                }

    return review.definition.url
            .replace('{revision}', parsedArgs.revision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::review
 * @see app/Http/Controllers/Master/StandardController.php:184
 * @route '/admin/revisi-standar/{revision}/tinjau'
 */
review.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::review
 * @see app/Http/Controllers/Master/StandardController.php:184
 * @route '/admin/revisi-standar/{revision}/tinjau'
 */
    const reviewForm = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: review.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::review
 * @see app/Http/Controllers/Master/StandardController.php:184
 * @route '/admin/revisi-standar/{revision}/tinjau'
 */
        reviewForm.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: review.url(args, options),
            method: 'post',
        })
    
    review.form = reviewForm
/**
* @see \App\Http\Controllers\Master\StandardController::publish
 * @see app/Http/Controllers/Master/StandardController.php:197
 * @route '/admin/revisi-standar/{revision}/terbit'
 */
export const publish = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

publish.definition = {
    methods: ["post"],
    url: '/admin/revisi-standar/{revision}/terbit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\StandardController::publish
 * @see app/Http/Controllers/Master/StandardController.php:197
 * @route '/admin/revisi-standar/{revision}/terbit'
 */
publish.url = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { revision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { revision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    revision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        revision: typeof args.revision === 'object'
                ? args.revision.id
                : args.revision,
                }

    return publish.definition.url
            .replace('{revision}', parsedArgs.revision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\StandardController::publish
 * @see app/Http/Controllers/Master/StandardController.php:197
 * @route '/admin/revisi-standar/{revision}/terbit'
 */
publish.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\StandardController::publish
 * @see app/Http/Controllers/Master/StandardController.php:197
 * @route '/admin/revisi-standar/{revision}/terbit'
 */
    const publishForm = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publish.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\StandardController::publish
 * @see app/Http/Controllers/Master/StandardController.php:197
 * @route '/admin/revisi-standar/{revision}/terbit'
 */
        publishForm.post = (args: { revision: number | { id: number } } | [revision: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publish.url(args, options),
            method: 'post',
        })
    
    publish.form = publishForm
const standards = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
save: Object.assign(save, save),
revise: Object.assign(revise, revise),
submit: Object.assign(submit, submit),
review: Object.assign(review, review),
publish: Object.assign(publish, publish),
}

export default standards