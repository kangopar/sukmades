import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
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
* @see \App\Http\Controllers\Master\InstrumentController::storeDraft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
export const storeDraft = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDraft.url(options),
    method: 'post',
})

storeDraft.definition = {
    methods: ["post"],
    url: '/admin/instrumen/draf',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::storeDraft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
storeDraft.url = (options?: RouteQueryOptions) => {
    return storeDraft.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::storeDraft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
storeDraft.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDraft.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::storeDraft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
    const storeDraftForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeDraft.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::storeDraft
 * @see app/Http/Controllers/Master/InstrumentController.php:136
 * @route '/admin/instrumen/draf'
 */
        storeDraftForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeDraft.url(options),
            method: 'post',
        })
    
    storeDraft.form = storeDraftForm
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
* @see \App\Http\Controllers\Master\InstrumentController::cloneVersion
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
export const cloneVersion = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cloneVersion.url(args, options),
    method: 'post',
})

cloneVersion.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/klon',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::cloneVersion
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
cloneVersion.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return cloneVersion.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::cloneVersion
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
cloneVersion.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cloneVersion.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::cloneVersion
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
    const cloneVersionForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cloneVersion.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::cloneVersion
 * @see app/Http/Controllers/Master/InstrumentController.php:147
 * @route '/admin/instrumen/{version}/klon'
 */
        cloneVersionForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cloneVersion.url(args, options),
            method: 'post',
        })
    
    cloneVersion.form = cloneVersionForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::saveElements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
export const saveElements = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveElements.url(args, options),
    method: 'post',
})

saveElements.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/unsur',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::saveElements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
saveElements.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return saveElements.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::saveElements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
saveElements.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveElements.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::saveElements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
    const saveElementsForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: saveElements.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::saveElements
 * @see app/Http/Controllers/Master/InstrumentController.php:177
 * @route '/admin/instrumen/{version}/unsur'
 */
        saveElementsForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: saveElements.url(args, options),
            method: 'post',
        })
    
    saveElements.form = saveElementsForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::addElement
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
export const addElement = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addElement.url(args, options),
    method: 'post',
})

addElement.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/unsur-baru',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::addElement
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
addElement.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return addElement.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::addElement
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
addElement.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addElement.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::addElement
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
    const addElementForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: addElement.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::addElement
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
        addElementForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: addElement.url(args, options),
            method: 'post',
        })
    
    addElement.form = addElementForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::addQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
export const addQuestion = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addQuestion.url(args, options),
    method: 'post',
})

addQuestion.definition = {
    methods: ["post"],
    url: '/admin/unsur-instrumen/{element}/pertanyaan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::addQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
addQuestion.url = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { element: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { element: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    element: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        element: typeof args.element === 'object'
                ? args.element.id
                : args.element,
                }

    return addQuestion.definition.url
            .replace('{element}', parsedArgs.element.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::addQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
addQuestion.post = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addQuestion.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::addQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
    const addQuestionForm = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: addQuestion.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::addQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
        addQuestionForm.post = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: addQuestion.url(args, options),
            method: 'post',
        })
    
    addQuestion.form = addQuestionForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::savePolicy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
export const savePolicy = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePolicy.url(args, options),
    method: 'post',
})

savePolicy.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/kebijakan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::savePolicy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
savePolicy.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return savePolicy.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::savePolicy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
savePolicy.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePolicy.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::savePolicy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
    const savePolicyForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: savePolicy.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::savePolicy
 * @see app/Http/Controllers/Master/InstrumentController.php:213
 * @route '/admin/instrumen/{version}/kebijakan'
 */
        savePolicyForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: savePolicy.url(args, options),
            method: 'post',
        })
    
    savePolicy.form = savePolicyForm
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
/**
* @see \App\Http\Controllers\Master\InstrumentController::updateQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
export const updateQuestion = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateQuestion.url(args, options),
    method: 'put',
})

updateQuestion.definition = {
    methods: ["put"],
    url: '/admin/pertanyaan-instrumen/{question}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::updateQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
updateQuestion.url = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { question: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { question: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    question: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        question: typeof args.question === 'object'
                ? args.question.id
                : args.question,
                }

    return updateQuestion.definition.url
            .replace('{question}', parsedArgs.question.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::updateQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
updateQuestion.put = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateQuestion.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::updateQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
    const updateQuestionForm = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateQuestion.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::updateQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
        updateQuestionForm.put = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateQuestion.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateQuestion.form = updateQuestionForm
const InstrumentController = { index, storeDraft, preview, cloneVersion, saveElements, addElement, addQuestion, savePolicy, submit, review, activate, archive, destroy, show, updateQuestion }

export default InstrumentController