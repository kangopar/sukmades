import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
export const add = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: add.url(args, options),
    method: 'post',
})

add.definition = {
    methods: ["post"],
    url: '/admin/unsur-instrumen/{element}/pertanyaan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
add.url = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return add.definition.url
            .replace('{element}', parsedArgs.element.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
add.post = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: add.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
    const addForm = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: add.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:203
 * @route '/admin/unsur-instrumen/{element}/pertanyaan'
 */
        addForm.post = (args: { element: number | { id: number } } | [element: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: add.url(args, options),
            method: 'post',
        })
    
    add.form = addForm
/**
* @see \App\Http\Controllers\Master\InstrumentController::update
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
export const update = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/admin/pertanyaan-instrumen/{question}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::update
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
update.url = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{question}', parsedArgs.question.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::update
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
update.put = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::update
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
    const updateForm = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::update
 * @see app/Http/Controllers/Master/InstrumentController.php:157
 * @route '/admin/pertanyaan-instrumen/{question}'
 */
        updateForm.put = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const questions = {
    add: Object.assign(add, add),
update: Object.assign(update, update),
}

export default questions