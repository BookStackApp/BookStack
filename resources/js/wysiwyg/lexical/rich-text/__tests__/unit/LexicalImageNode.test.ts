import {createTestContext} from "lexical/__tests__/utils";
import {$createDetailsNode} from "@lexical/rich-text/LexicalDetailsNode";
import {$isImageNode, ImageNode} from "@lexical/rich-text/LexicalImageNode";
import {$htmlToNodes} from "../../../../utils/nodes";

const editorConfig = Object.freeze({
    namespace: '',
    theme: {
    },
});

describe('LexicalImageNode tests', () => {

    describe('importDOM()', () => {
        test('it correctly handles percentage based widths and heights', () => {
            const {editor} = createTestContext();
            let imageNode!: ImageNode;
            let width!: string;
            let height!: string;

            editor.updateAndCommit(() => {
                const nodes = $htmlToNodes(editor, '<img src="https://example.com/icon.png" width="52%" height="32%">');
                if (nodes.length > 0 && $isImageNode(nodes[0])) {
                    imageNode = nodes[0];
                    width = imageNode.getWidth();
                    height = imageNode.getHeight();
                }
            });

            expect(imageNode).toBeInstanceOf(ImageNode);
            expect(width).toBe('52%');
            expect(height).toBe('32%');
        });
    });

    test('createDOM()', () => {
        const {editor} = createTestContext();
        let html!: string;

        editor.updateAndCommit(() => {
            const details = $createDetailsNode();
            html = details.createDOM(editorConfig, editor).outerHTML;
        });

        expect(html).toBe(`<details draggable="true" contenteditable="false"><summary contenteditable="false"></summary></details>`);
    });
})