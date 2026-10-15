import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:21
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
 * @see app/Http/Controllers/Master/InstrumentController.php:21
 * @route '/admin/instrumen'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:21
 * @route '/admin/instrumen'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:21
 * @route '/admin/instrumen'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:21
 * @route '/admin/instrumen'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:21
 * @route '/admin/instrumen'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\InstrumentController::index
 * @see app/Http/Controllers/Master/InstrumentController.php:21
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
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:45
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
 * @see app/Http/Controllers/Master/InstrumentController.php:45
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
 * @see app/Http/Controllers/Master/InstrumentController.php:45
 * @route '/admin/instrumen/{version}'
 */
show.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:45
 * @route '/admin/instrumen/{version}'
 */
show.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:45
 * @route '/admin/instrumen/{version}'
 */
    const showForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:45
 * @route '/admin/instrumen/{version}'
 */
        showForm.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\InstrumentController::show
 * @see app/Http/Controllers/Master/InstrumentController.php:45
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
 * @see app/Http/Controllers/Master/InstrumentController.php:82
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
 * @see app/Http/Controllers/Master/InstrumentController.php:82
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
 * @see app/Http/Controllers/Master/InstrumentController.php:82
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
updateQuestion.put = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateQuestion.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::updateQuestion
 * @see app/Http/Controllers/Master/InstrumentController.php:82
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
 * @see app/Http/Controllers/Master/InstrumentController.php:82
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
const InstrumentController = { index, show, updateQuestion }

export default InstrumentController