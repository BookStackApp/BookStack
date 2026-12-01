import {
    $createTableCellNode,
    $createTableNode,
    $createTableRowNode,
    $isTableNode,
    applyTableHandlers,
    type HTMLTableElementWithWithTableSelectionState,
    type TableNode,
} from '@lexical/table';
import {
    $createParagraphNode,
    $createTextNode,
    $getRoot,
    $getSelection,
    $isRangeSelection,
    type TextNode,
} from 'lexical';
import {$findMatchingParent} from '@lexical/utils';
import {
    createTestContext,
    destroyFromContext,
    dispatchKeydownEventForNode,
} from 'lexical/__tests__/utils';
import {$createLinkNode} from "@lexical/link";

describe('Table cell arrow-key exit', () => {
    test('ArrowLeft/ArrowRight at the end of inline elements adjacent to siblings remains in cell', async () => {
        const context = createTestContext();
        const {editor} = context;

        let tableNode!: TableNode;
        let afterBoldText!: TextNode;
        let boldText!: TextNode;

        editor.updateAndCommit(() => {
            const before = $createParagraphNode();
            before.append($createTextNode('Before'));

            const after = $createParagraphNode();
            after.append($createTextNode('After'));

            const cellParagraph = $createParagraphNode();
            afterBoldText = $createTextNode('Text');
            boldText = $createTextNode('Bold');
            boldText.setFormat('bold');
            const linkNode = $createLinkNode('https://example.com');
            cellParagraph.append(linkNode, boldText, afterBoldText);

            const cell = $createTableCellNode(0);
            cell.append(cellParagraph);

            const row = $createTableRowNode();
            row.append(cell);

            tableNode = $createTableNode();
            tableNode.append(row);

            $getRoot().append(before, tableNode, after);
        });

        const isSelectionInTable = () => {
            return new Promise((res) => {
                editor.getEditorState().read(() => {
                    const selection = $getSelection();
                    const selectionStayedInTable = $isRangeSelection(selection)
                        && !!$findMatchingParent(selection.anchor.getNode(), $isTableNode);
                    res(selectionStayedInTable);
                });
            });
        };

        // createTestContext() does not attach table arrow-key handlers itself,
        // so we manually apply them directly to the rendered table element.
        const tableElement = editor.getElementByKey(tableNode.getKey()) as HTMLTableElementWithWithTableSelectionState;
        const tableObserver = applyTableHandlers(tableNode, tableElement, editor, true);

        editor.updateAndCommit(() => {
            boldText.select(0, 0);
        });

        dispatchKeydownEventForNode(afterBoldText, editor, 'ArrowLeft');
        expect(await isSelectionInTable()).toBe(true);

        editor.updateAndCommit(() => {
            boldText.select(4, 4);
        });

        dispatchKeydownEventForNode(boldText, editor, 'ArrowRight');
        expect(await isSelectionInTable()).toBe(true);

        tableObserver.removeListeners();
        destroyFromContext(context);
    });
});