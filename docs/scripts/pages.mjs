// The pages of this package: the reference of its classes, read from src/ (the same as every package), and the reference of
// its functions. The helpers are global functions, in src/helpers/<group>.php, which the generator of the classes does not
// read: they are read here, one page for each file, with the signature as it is written, the docblock and the parameters.
import { existsSync, readdirSync, readFileSync } from 'node:fs'
import { join } from 'node:path'
import { Engine } from 'php-parser'
import { apiPages } from './api.mjs'

const parser = new Engine({
  parser: { php8: true, extractDoc: true, suppressErrors: true },
  ast: { withPositions: true },
})

// The functions that a tree declares, wherever they are (the helpers sit in `if (! function_exists(...))`).
const functionsOf = (node, found = []) => {
  if (node && typeof node === 'object') {
    if (node.kind === 'function') {
      found.push(node)
    }

    for (const value of Object.values(node)) {
      if (value && typeof value === 'object') {
        functionsOf(value, found)
      }
    }
  }

  return found
}

// A docblock as { summary, text, params, ret }: the text of the lines, and the tags @param and @return.
const docblock = (node) => {
  const comment = (node.leadingComments ?? [])
    .filter((item) => item.kind === 'commentblock' && item.value.startsWith('/**'))
    .at(-1)
  const result = { text: '', params: new Map(), ret: '' }

  if (!comment) {
    return result
  }

  const lines = comment.value
    .replace(/^\/\*\*|\*\/$/g, '')
    .split('\n')
    .map((line) => line.replace(/^\s*\* ?/, ''))
  const text = []
  let tag = null

  for (const line of lines) {
    const param = /^@param\s+(\S+(?:\s*[|<][^$]*)?)\s+\$(\w+)\s*(.*)$/.exec(line)
    const ret = /^@return\s+(\S+)\s*(.*)$/.exec(line)

    if (param) {
      tag = { description: param[3], type: param[1].trim() }
      result.params.set(param[2], tag)
    } else if (ret) {
      tag = null
      result.ret = ret[2]
      result.retType = ret[1]
    } else if (/^@/.test(line)) {
      tag = null
    } else if (tag && '' !== line.trim()) {
      tag.description += ` ${line.trim()}`
    } else if (!tag) {
      text.push(line)
    }
  }

  result.text = text.join('\n').trim()

  return result
}

const escapeCell = (value) => String(value).replaceAll('|', '\\|')

// One function as a section of a page.
const section = (node, source, path, repository, blob) => {
  const name = node.name.name ?? node.name
  const signature = source
    .slice(node.loc.start.offset, node.body.loc.start.offset)
    .replace(/\s+/g, ' ')
    .replace(/\( /g, '(')
    .replace(/, \)/g, ')')
    .replace(/ \)/g, ')')
    .trim()
  const doc = docblock(node)
  const blobPath = repository.includes('gitlab') ? '/-/blob/' : '/blob/'
  const rows = (node.arguments ?? []).map((argument) => {
    const parameter = argument.name.name ?? argument.name
    const tag = doc.params.get(parameter)
    const declared = argument.value
      ? `\`${source.slice(argument.value.loc.start.offset, argument.value.loc.end.offset)}\``
      : ''

    return `| \`$${parameter}\` | \`${escapeCell(tag?.type ?? '')}\` | ${declared} | ${escapeCell(tag?.description ?? '')} |`
  })
  const lines = [
    `## \`${name}\``,
    '',
    '```php',
    signature,
    '```',
    '',
    doc.text || 'This function has no description in the source.',
    '',
  ]

  if (rows.length > 0) {
    lines.push(
      '| Parameter | Type | Default | Description |',
      '| --- | --- | --- | --- |',
      ...rows,
      '',
    )
  }

  if (doc.ret) {
    lines.push(`**Returns** \`${escapeCell(doc.retType ?? '')}\`: ${doc.ret}`, '')
  }

  if (repository) {
    lines.push(
      `[Source](${repository}${blobPath}${blob}/${path}#L${node.loc.start.line})`,
      '',
    )
  }

  return lines.join('\n')
}

const functionPages = ({ root, repository, blob }) => {
  const pages = new Map()
  const directory = join(root, 'src/helpers')

  if (!existsSync(directory)) {
    return pages
  }

  const files = readdirSync(directory)
    .filter((file) => file.endsWith('.php'))
    .sort()

  files.forEach((file, index) => {
    const source = readFileSync(join(directory, file), 'utf8')
    const group = file.replace(/\.php$/, '')
    const functions = functionsOf(parser.parseCode(source, file))

    if (functions.length === 0) {
      return
    }

    const title = `${group.charAt(0).toUpperCase()}${group.slice(1)} helpers`
    const summary = functions
      .map((node) => `\`${node.name.name ?? node.name}()\``)
      .join(', ')

    pages.set(
      `reference/functions/${group}.md`,
      [
        '---',
        `title: ${JSON.stringify(title)}`,
        `description: ${JSON.stringify(`The ${group} helpers: ${functions.map((node) => `${node.name.name ?? node.name}()`).join(', ')}.`)}`,
        'sidebar:',
        `  order: ${index + 1}`,
        '---',
        '',
        `The functions of \`src/helpers/${file}\`: ${summary}. They are global functions, available as soon as the package is installed.`,
        '',
        ...functions.map((node) =>
          section(node, source, `src/helpers/${file}`, repository, blob),
        ),
      ].join('\n'),
    )
  })

  return pages
}

export default async ({ root, dataDir, site, banner }) => {
  const pages = new Map()
  const blob = site.version === 'next' ? 'main' : site.version

  for (const [path, text] of apiPages({
    root,
    repository: site.repository,
    blob,
    dataDir,
  })) {
    pages.set(path, banner ? text.replace('---\n', `---\n${banner}`) : text)
  }

  const reference = pages.size

  for (const [path, text] of functionPages({
    root,
    repository: site.repository,
    blob,
  })) {
    pages.set(path, banner ? text.replace('---\n', `---\n${banner}`) : text)
  }

  return {
    pages,
    note: `${reference} pages of reference, ${pages.size - reference} of functions`,
  }
}
