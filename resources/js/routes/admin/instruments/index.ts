import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import elementsE1f321 from './elements'
import questions from './questions'
/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/instrumen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:20
 * @route '/admin/instrumen'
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
* @see \App\Http\Controllers\Master\InstrumentController::draft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
export const draft = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: draft.url(options),
    method: 'post',
})

draft.definition = {
    methods: ["post"],
    url: '/admin/instrumen/draf',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::draft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
draft.url = (options?: RouteQueryOptions) => {
    return draft.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::draft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
draft.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: draft.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::draft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
    const draftForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: draft.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::draft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
        draftForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: draft.url(options),
            method: 'post',
        })
    
    draft.form = draftForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
export const preview = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: preview.url(args, options),
    method: 'get',
})

preview.definition = {
    methods: ["get","head"],
    url: '/admin/instrumen/{version}/pratinjau',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
preview.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return preview.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
preview.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: preview.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
preview.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: preview.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
    const previewForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: preview.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
        previewForm.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: preview.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\InstrumentController::preview
 * @see app/Http/Controllers/Master/InstrumentController.php:125
 * @route '/admin/instrumen/{version}/pratinjau'
 */
        previewForm.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: preview.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    preview.form = previewForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::clone
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
export const clone = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: clone.url(args, options),
    method: 'post',
})

clone.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/klon',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::clone
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
clone.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return clone.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::clone
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
clone.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: clone.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::clone
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
    const cloneForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: clone.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::clone
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
        cloneForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: clone.url(args, options),
            method: 'post',
        })
    
    clone.form = cloneForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::elements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
export const elements = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: elements.url(args, options),
    method: 'post',
})

elements.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/unsur',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::elements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
elements.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return elements.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::elements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
elements.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: elements.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::elements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
    const elementsForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: elements.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::elements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
        elementsForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: elements.url(args, options),
            method: 'post',
        })
    
    elements.form = elementsForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::policy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
export const policy = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: policy.url(args, options),
    method: 'post',
})

policy.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/kebijakan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::policy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
policy.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return policy.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::policy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
policy.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: policy.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::policy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
    const policyForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: policy.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::policy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
        policyForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: policy.url(args, options),
            method: 'post',
        })
    
    policy.form = policyForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::submit
 * @see app/Http/Controllers/Master/InstrumentController.php:227
 * @route '/admin/instrumen/{version}/ajukan'
 */
export const submit = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

submit.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/ajukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::submit
 * @see app/Http/Controllers/Master/InstrumentController.php:227
 * @route '/admin/instrumen/{version}/ajukan'
 */
submit.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return submit.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::submit
 * @see app/Http/Controllers/Master/InstrumentController.php:227
 * @route '/admin/instrumen/{version}/ajukan'
 */
submit.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::submit
 * @see app/Http/Controllers/Master/InstrumentController.php:227
 * @route '/admin/instrumen/{version}/ajukan'
 */
    const submitForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::submit
 * @see app/Http/Controllers/Master/InstrumentController.php:227
 * @route '/admin/instrumen/{version}/ajukan'
 */
        submitForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit.url(args, options),
            method: 'post',
        })
    
    submit.form = submitForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::review
 * @see app/Http/Controllers/Master/InstrumentController.php:237
 * @route '/admin/instrumen/{version}/tinjau'
 */
export const review = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

review.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/tinjau',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::review
 * @see app/Http/Controllers/Master/InstrumentController.php:237
 * @route '/admin/instrumen/{version}/tinjau'
 */
review.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return review.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::review
 * @see app/Http/Controllers/Master/InstrumentController.php:237
 * @route '/admin/instrumen/{version}/tinjau'
 */
review.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::review
 * @see app/Http/Controllers/Master/InstrumentController.php:237
 * @route '/admin/instrumen/{version}/tinjau'
 */
    const reviewForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: review.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::review
 * @see app/Http/Controllers/Master/InstrumentController.php:237
 * @route '/admin/instrumen/{version}/tinjau'
 */
        reviewForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: review.url(args, options),
            method: 'post',
        })
    
    review.form = reviewForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::activate
 * @see app/Http/Controllers/Master/InstrumentController.php:251
 * @route '/admin/instrumen/{version}/aktifkan'
 */
export const activate = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: activate.url(args, options),
    method: 'post',
})

activate.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/aktifkan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::activate
 * @see app/Http/Controllers/Master/InstrumentController.php:251
 * @route '/admin/instrumen/{version}/aktifkan'
 */
activate.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return activate.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::activate
 * @see app/Http/Controllers/Master/InstrumentController.php:251
 * @route '/admin/instrumen/{version}/aktifkan'
 */
activate.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: activate.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::activate
 * @see app/Http/Controllers/Master/InstrumentController.php:251
 * @route '/admin/instrumen/{version}/aktifkan'
 */
    const activateForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: activate.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::activate
 * @see app/Http/Controllers/Master/InstrumentController.php:251
 * @route '/admin/instrumen/{version}/aktifkan'
 */
        activateForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: activate.url(args, options),
            method: 'post',
        })
    
    activate.form = activateForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::archive
 * @see app/Http/Controllers/Master/InstrumentController.php:261
 * @route '/admin/instrumen/{version}/arsip'
 */
export const archive = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archive.url(args, options),
    method: 'post',
})

archive.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/arsip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::archive
 * @see app/Http/Controllers/Master/InstrumentController.php:261
 * @route '/admin/instrumen/{version}/arsip'
 */
archive.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return archive.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::archive
 * @see app/Http/Controllers/Master/InstrumentController.php:261
 * @route '/admin/instrumen/{version}/arsip'
 */
archive.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archive.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::archive
 * @see app/Http/Controllers/Master/InstrumentController.php:261
 * @route '/admin/instrumen/{version}/arsip'
 */
    const archiveForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: archive.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::archive
 * @see app/Http/Controllers/Master/InstrumentController.php:261
 * @route '/admin/instrumen/{version}/arsip'
 */
        archiveForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: archive.url(args, options),
            method: 'post',
        })
    
    archive.form = archiveForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::destroy
 * @see app/Http/Controllers/Master/InstrumentController.php:271
 * @route '/admin/instrumen/{version}'
 */
export const destroy = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/instrumen/{version}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::destroy
 * @see app/Http/Controllers/Master/InstrumentController.php:271
 * @route '/admin/instrumen/{version}'
 */
destroy.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return destroy.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::destroy
 * @see app/Http/Controllers/Master/InstrumentController.php:271
 * @route '/admin/instrumen/{version}'
 */
destroy.delete = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::destroy
 * @see app/Http/Controllers/Master/InstrumentController.php:271
 * @route '/admin/instrumen/{version}'
 */
    const destroyForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::destroy
 * @see app/Http/Controllers/Master/InstrumentController.php:271
 * @route '/admin/instrumen/{version}'
 */
        destroyForm.delete = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
export const show = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/instrumen/{version}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
show.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return show.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
show.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
show.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
    const showForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
        showForm.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:81
 * @route '/admin/instrumen/{version}'
 */
        showForm.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const instruments = {
    index: Object.assign(index, index),
draft: Object.assign(draft, draft),
preview: Object.assign(preview, preview),
clone: Object.assign(clone, clone),
elements: Object.assign(elements, elementsE1f321),
questions: Object.assign(questions, questions),
policy: Object.assign(policy, policy),
submit: Object.assign(submit, submit),
review: Object.assign(review, review),
activate: Object.assign(activate, activate),
archive: Object.assign(archive, archive),
destroy: Object.assign(destroy, destroy),
show: Object.assign(show, show),
}

export default instruments